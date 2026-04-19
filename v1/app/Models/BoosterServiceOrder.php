<?php

namespace App\Models;

use App\Services\SmmcostService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class BoosterServiceOrder extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'booster_service_id',
        'url',
        'quantity',
        'total_price',
        'status',
        'meta_data',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'meta_data' => 'array',
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::created(function (BoosterServiceOrder $order) {
            // Ensure the relationship is loaded to avoid extra queries if already loaded.
            $order->loadMissing('boosterService');
            static::dispatchToSmmcostProvider($order);
        });
    }

    /**
     * Get the user that owns the order.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the booster service for the order.
     */
    public function boosterService(): BelongsTo
    {
        return $this->belongsTo(BoosterService::class);
    }

    /**
     * Gửi yêu cầu sang nhà cung cấp SMMCost ngay sau khi order được tạo.
     */
    protected static function dispatchToSmmcostProvider(BoosterServiceOrder $order, bool $allowManual = false): void
    {
        $configKeys = [
            'provider' => 'provider',
            'endpoint' => 'endpoint',
            'headers' => 'httpHeader',
            'headersFallback' => 'headers',
            'method' => 'httpMethod',
            'methodFallback' => 'method',
            'payload' => 'payload',
            'payloadSchema' => 'payloadSchema',
        ];

        $service = $order->boosterService;

        if ($service === null) {
            return;
        }

        if ($service->operation_mode !== 'automation' && ! $allowManual) {
            return;
        }

        $apiConfig = $service->api_config;

        if (! is_array($apiConfig)) {
            return;
        }

        $providerKey = $configKeys['provider'];
        $endpointKey = $configKeys['endpoint'];
        $headersKey = $configKeys['headers'];
        $headersFallbackKey = $configKeys['headersFallback'];
        $methodKey = $configKeys['method'];
        $methodFallbackKey = $configKeys['methodFallback'];
        $payloadKey = $configKeys['payload'];
        $payloadSchemaKey = $configKeys['payloadSchema'];

        $provider = data_get($apiConfig, $providerKey);

        if ($provider !== null && strcasecmp((string) $provider, 'smmcost') !== 0) {
            return;
        }

        $endpoint = data_get($apiConfig, $endpointKey);
        $headers = data_get($apiConfig, $headersKey, data_get($apiConfig, $headersFallbackKey, []));
        $httpMethod = data_get($apiConfig, $methodKey, data_get($apiConfig, $methodFallbackKey));
        $payload = data_get($apiConfig, $payloadKey, data_get($apiConfig, $payloadSchemaKey, []));

        if (! is_string($endpoint) || trim($endpoint) === '') {
            $endpoint = null;
        }

        $headers = is_array($headers) ? $headers : [];
        $httpMethod = is_string($httpMethod) && trim($httpMethod) !== '' ? $httpMethod : null;
        $payload = is_array($payload) ? $payload : [];
        $payload = static::replacePayloadFormDataPlaceholders($payload, $order);

        $response = app(SmmcostService::class)->sendRequest(
            endpoint: $endpoint,
            httpHeader: $headers,
            httpMethod: $httpMethod,
            payload: $payload
        );

        $status = $response !== null ? 'completed' : 'failed';

        if ($response !== null) {
            Log::info('SMMCOST order processed successfully', [
                'order_id' => $order->id,
                'service_id' => $service->id,
            ]);
        } else {
            Log::warning('SMMCOST order processing failed', [
                'order_id' => $order->id,
                'service_id' => $service->id,
            ]);
        }

        $metaData = $order->meta_data ?? [];
        $metaData['smmcost'] = array_filter([
            'status' => $status,
            'response' => $response,
        ], static fn ($value) => $value !== null && $value !== []);

        $order->forceFill([
            'status' => $status,
            'meta_data' => $metaData,
        ])->save();
    }

    /**
     * Trigger SMMCost processing for this order manually.
     */
    public function processViaSmmcost(): void
    {
        $this->loadMissing('boosterService');
        static::dispatchToSmmcostProvider($this, true);
    }

    /**
     * Thay thế các placeholder _formData:<fieldName> bằng dữ liệu từ order.
     */
    protected static function replacePayloadFormDataPlaceholders(array $payload, BoosterServiceOrder $order): array
    {
        $orderData = $order->toArray();

        $prefixes = ['_orderData:', '_formData:'];

        array_walk_recursive($payload, static function (&$value) use ($order, $orderData, $prefixes) {
            if (! is_string($value)) {
                return;
            }

            $matchedPrefix = null;

            foreach ($prefixes as $prefix) {
                if (str_starts_with($value, $prefix)) {
                    $matchedPrefix = $prefix;
                    break;
                }
            }

            if ($matchedPrefix === null) {
                return;
            }

            $fieldPath = trim(substr($value, strlen($matchedPrefix)));

            if ($fieldPath === '') {
                return;
            }

            if (Arr::has($orderData, $fieldPath)) {
                $value = Arr::get($orderData, $fieldPath);
                return;
            }

            $value = data_get($order, $fieldPath);
        });

        return $payload;
    }
}
