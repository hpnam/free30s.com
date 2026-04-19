<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Models\BoosterServiceOrder;
use App\Models\BoosterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class BoosterServiceOrderController extends Controller
{
    private const RECAPTCHA_ACTION = 'submit_order';

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $query = $user->orders()->with('boosterService')->latest();

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('service_code')) {
            $query->whereHas('boosterService', function ($q) use ($request) {
                $q->where('code', $request->service_code);
            });
        }

        $orders = $query->paginate(15)->withQueryString();
        $services = BoosterService::where('status', 'enable')->get();

        return view('orders.index', compact('orders', 'services'));
    }

    /**
     * Show the form for creating a new booster service order.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $fastsamplingServices = $this->getFastSamplingServicesConfig();

        if (empty($fastsamplingServices)) {
            $services = collect();
        } else {
            $serviceCodes = array_keys($fastsamplingServices);

            $services = BoosterService::where('status', 'enable')
                ->whereIn('code', $serviceCodes)
                ->get();

            $availableCodes = $services->pluck('code')->all();
            $fastsamplingServices = array_intersect_key($fastsamplingServices, array_flip($availableCodes));
        }

        return view('orders.fast-sampling', [
            'services' => $services,
            'recaptchaAction' => self::RECAPTCHA_ACTION,
            'fastsamplingServices' => $fastsamplingServices,
        ]);
    }

    /**
     * Store a newly created booster service order in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $rules = [
            'service_code' => ['required', 'exists:booster_services,code'],
            'url' => ['required', 'url', 'max:2048'],
            'quantity' => ['required', 'integer', 'min:1'],
            'total_price' => ['required', 'numeric', 'min:0'],
            'opacity' => ['nullable', 'numeric', 'min:0', 'max:1'],
            'redirect_to' => ['nullable', 'string', 'in:fast-sampling,orders-index,workspace'],
        ];

        $shouldVerifyRecaptcha = $this->shouldVerifyRecaptcha($request);

        if ($shouldVerifyRecaptcha) {
            $rules['g-recaptcha-response'] = ['required', 'string'];
        }

        $messages = [
            'g-recaptcha-response.required' => __('Please complete the reCAPTCHA verification.'),
        ];

        $validated = $request->validate($rules, $messages);
        $redirectPreference = $validated['redirect_to'] ?? null;
        $isFastSamplingRequest = $redirectPreference === 'fast-sampling';
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $isGuest = $user === null;
        $fastSamplingServices = $this->getFastSamplingServicesConfig();
        $serviceConfig = $fastSamplingServices[$validated['service_code']] ?? [];
        $configuredQuantity = $serviceConfig['quantity'] ?? null;
        $configuredOpacity = $serviceConfig['opacity'] ?? null;

        $shouldForceConfiguredQuantity = $configuredQuantity !== null
            && $isFastSamplingRequest
            && ($isGuest || ! $request->filled('quantity') || (int) $validated['quantity'] <= 0);

        if ($shouldForceConfiguredQuantity) {
            $validated['quantity'] = $configuredQuantity;
        }

        $quantity = (int) $validated['quantity'];
        $promoQuantity = 0;

        if ($isFastSamplingRequest && $configuredQuantity !== null) {
            $promoQuantity = max((int) $configuredQuantity, 0);
        }

        if ($quantity <= 0) {
            $quantity = 1;
        }

        $validated['quantity'] = $quantity;

        $fastSamplingMeta = null;

        if ($isFastSamplingRequest && isset($fastSamplingServices[$validated['service_code']])) {
            $fastSamplingMeta = array_filter([
                'opacity' => $configuredOpacity,
                'quantity' => $quantity,
                'promo_quantity' => $promoQuantity > 0 ? $promoQuantity : null,
            ], static fn ($value) => $value !== null);

            if ($fastSamplingMeta === []) {
                $fastSamplingMeta = null;
            }
        }

        if ($shouldVerifyRecaptcha && ! $this->verifyRecaptchaToken(
            $request->input('g-recaptcha-response'),
            $request->ip(),
            self::RECAPTCHA_ACTION
        )) {
            return back()
                ->withErrors(['g-recaptcha-response' => __('reCAPTCHA verification failed. Please try again.')])
                ->withInput();
        }

        $service = BoosterService::where('code', $validated['service_code'])->firstOrFail();

        // Recalculate total price on the backend for security
        $payableQuantity = max($quantity - $promoQuantity, 0);
        $totalPrice = $service->unit_price * $payableQuantity;

        $submittedTotal = (float) ($validated['total_price'] ?? 0);

        if (abs($totalPrice - $submittedTotal) > 0.01) {
            Log::warning('Order total mismatch detected', [
                'service_code' => $service->code,
                'calculated_total' => $totalPrice,
                'submitted_total' => $submittedTotal,
                'quantity' => $quantity,
                'promo_quantity' => $promoQuantity,
                'user_id' => $user?->id,
            ]);
        }

        if (! $isGuest && $user->balance < $totalPrice) {
            return back()->with('error', __('You do not have enough balance to place this order.'))->withInput();
        }

        $orderStatus = $service->operation_mode === 'automation' ? 'processing' : 'pending';

        $orderData = [
            'user_id' => $isGuest ? null : $user->id,
            'booster_service_id' => $service->id,
            'url' => $validated['url'],
            'quantity' => $quantity,
            'total_price' => $totalPrice,
            'status' => $orderStatus,
            'meta_data' => array_filter([
                'client_ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'submitted_by_guest' => $isGuest,
                'fast_sampling' => $fastSamplingMeta,
                'tags' => $isFastSamplingRequest ? ['fast-sampling'] : null,
            ], static fn ($value) => $value !== null),
        ];

        $order = BoosterServiceOrder::create($orderData);

        // Deduct the amount from the user's wallet
        if (! $isGuest) {
            $user->withdraw($totalPrice, ['description' => "Payment for Order #{$order->id}"]);
        }

        $redirectRoute = match ($redirectPreference) {
            'fast-sampling' => 'orders.fast-sampling',
            'workspace' => 'workspace',
            'orders-index' => 'orders.index',
            default => $isGuest ? 'orders.fast-sampling' : 'orders.index',
        };

        return redirect()->route($redirectRoute)->with('success', __('Order #:id has been placed successfully!', ['id' => $order->id]));
    }

    /**
     * Determine whether reCAPTCHA should be enforced.
     */
    protected function shouldVerifyRecaptcha(Request $request): bool
    {
        if (! filled(config('services.recaptcha.site_key')) || ! filled(config('services.recaptcha.secret_key'))) {
            return false;
        }

        if ($request->user()) {
            return false;
        }

        return true;
    }

    /**
     * Verify the reCAPTCHA token with Google's API.
     */
    protected function verifyRecaptchaToken(?string $token, ?string $ip = null, ?string $expectedAction = null): bool
    {
        if (empty($token)) {
            return false;
        }

        $secret = config('services.recaptcha.secret_key');

        if (empty($secret)) {
            return true;
        }

        try {
            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $ip,
            ]);
        } catch (\Throwable $exception) {
            Log::error('reCAPTCHA request failed', ['exception' => $exception]);
            return false;
        }

        if (! $response->successful()) {
            Log::warning('reCAPTCHA verification returned non-success status', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return false;
        }

        $result = $response->json();
        $success = (bool) data_get($result, 'success', false);

        if (! $success) {
            Log::info('reCAPTCHA verification was not successful', ['result' => $result]);
            return false;
        }

        if ($expectedAction !== null && data_get($result, 'action') !== $expectedAction) {
            Log::warning('reCAPTCHA action mismatch', [
                'expected' => $expectedAction,
                'actual' => data_get($result, 'action'),
            ]);

            return false;
        }

        $score = data_get($result, 'score');
        if (is_numeric($score) && (float) $score < 0.5) {
            Log::info('reCAPTCHA score below threshold', ['score' => $score]);

            return false;
        }

        return true;
    }

    /**
     * Get the normalized fast sampling service configuration.
     *
     * @return array<string, array{opacity?: float, quantity?: int}>
     */
    protected function getFastSamplingServicesConfig(): array
    {
        $services = config('fast-sampling.services', []);
        $normalized = [];

        foreach ($services as $code => $settings) {
            if (! is_string($code) || $code === '') {
                continue;
            }

            $opacity = null;
            $quantity = null;

            if (is_array($settings)) {
                if (array_key_exists('opacity', $settings)) {
                    $opacityValue = $settings['opacity'];
                    if ($opacityValue !== null && $opacityValue !== '' && is_numeric($opacityValue)) {
                        $opacity = (float) $opacityValue;
                    }
                }

                if (array_key_exists('quantity', $settings)) {
                    $quantityValue = $settings['quantity'];
                    if ($quantityValue !== null && is_numeric($quantityValue)) {
                        $quantityCandidate = (int) round($quantityValue);
                        if ($quantityCandidate > 0) {
                            $quantity = $quantityCandidate;
                        }
                    }
                }
            } elseif (is_numeric($settings)) {
                $numericValue = (float) $settings;

                if ($numericValue >= 0.0 && $numericValue <= 1.0) {
                    $opacity = $numericValue;
                } else {
                    $quantityCandidate = (int) round($numericValue);
                    if ($quantityCandidate > 0) {
                        $quantity = $quantityCandidate;
                    }
                }
            }

            $normalized[$code] = [];

            if ($opacity !== null) {
                $normalized[$code]['opacity'] = $opacity;
            }

            if ($quantity !== null) {
                $normalized[$code]['quantity'] = $quantity;
            }
        }

        return $normalized;
    }
}
