<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialLoginController extends Controller
{
    /**
     * Supported OAuth providers.
     *
     * @var array<int, string>
     */
    protected array $providers = [
        'google',
        'facebook',
        'linkedin',
    ];

    /**
     * Redirect the user to the provider authentication page.
     */
    public function redirect(string $provider): RedirectResponse
    {
        $this->ensureValidProvider($provider);

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Obtain the user information from provider and log them in.
     */
    public function callback(string $provider): RedirectResponse
    {
        $this->ensureValidProvider($provider);

        $socialUser = Socialite::driver($provider)->stateless()->user();

        $email = $socialUser->getEmail();
        $providerId = (string) $socialUser->getId();

        // Providers like Facebook may return null email without the correct scope.
        if (blank($email)) {
            $email = sprintf('%s_%s@social-login.local', $provider, $providerId);
        }

        $user = User::query()
            ->where('provider_name', $provider)
            ->where('provider_id', $providerId)
            ->first();

        if (! $user && $email) {
            $user = User::where('email', $email)->first();
        }

        if (! $user) {
            $user = User::create([
                'name' => $socialUser->getName() ?: $socialUser->getNickname() ?: Str::of($email)->before('@'),
                'email' => $email,
                'password' => Hash::make(Str::random(40)),
            ]);
        }

        $user->forceFill([
            'provider_name' => $provider,
            'provider_id' => $providerId,
        ]);

        if ($email && blank($user->email_verified_at)) {
            $user->forceFill(['email_verified_at' => now()]);
        }

        $user->save();

        Auth::login($user, true);

        return redirect()->intended(config('fortify.home', '/dashboard'));
    }

    /**
     * Ensure the given provider is supported.
     */
    protected function ensureValidProvider(string $provider): void
    {
        if (! in_array($provider, $this->providers, true)) {
            abort(404);
        }
    }
}
