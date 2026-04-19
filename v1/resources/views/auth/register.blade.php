<x-base-layout variant="guest" wrapper-class="min-h-screen flex flex-col app-shell" main-class="flex-1 flex items-center justify-center px-4 py-10">
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Tạo tài khoản Free30s') }}
        </h2>
    </x-slot>
    @include('orders._light-theme')

    @once
        <style>
            .tiktok-text-shadow {
                font: 900 clamp(22px, 5vw, 32px) / 1.05 "Inter", system-ui;
                color: #0f172a;
                letter-spacing: 0.5px;
                text-shadow:
                    2px 2px 0 rgba(238, 29, 82, 0.9),
                    -2px -2px 0 rgba(105, 201, 208, 0.9);
            }

            .guest-dark .tiktok-text-shadow {
                color: #ffffff;
            }

            @media (max-width: 640px) {
                .tiktok-text-shadow {
                    font-size: clamp(18px, 7vw, 26px);
                    line-height: 1.12;
                }
            }

            @keyframes fast-sampling-arrow {
                0% {
                    transform: translateY(-30px);
                    opacity: 0;
                }
                25% {
                    opacity: 0.35;
                }
                55% {
                    transform: translateY(0);
                    opacity: 1;
                }
                70%,
                80%,
                100% {
                    transform: translateY(0);
                }
                100% {
                    opacity: 0;
                }
            }

            .animate-fast-sampling-arrow {
                animation: fast-sampling-arrow 2.6s cubic-bezier(0.32, 0.72, 0.35, 1) infinite;
            }
        </style>
    @endonce

    <div class="w-full flex flex-col items-center gap-10">
        <div class="w-full">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="py-8 text-center text-white">
                    <p class="tiktok-text-shadow uppercase tracking-widest">
                        {{ __('LOG IN NOW TO UNLOCK THE ENHANCED EXPERIENCE!') }}
                    </p>
                    <p class="mt-3 text-lg font-medium">
                        {{ __("EXPERIENCE IT NOW BEFORE IT'S TOO LATE") }}
                    </p>
                    <div class="mt-4 flex justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-10 text-white drop-shadow-lg animate-fast-sampling-arrow" viewBox="0 0 24 24" fill="none">
                            <path d="M12 4v13m0 0 5-5m-5 5-5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <x-authentication-card class="w-full max-w-md">

            <x-validation-errors class="mb-4" />

            <form method="POST" action="{{ route('register') }}" class="w-full">
                @csrf

                <div>
                    <x-label for="name" value="{{ __('Name') }}" />
                    <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                </div>

                <div class="mt-4">
                    <x-label for="email" value="{{ __('Email') }}" />
                    <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                </div>

                <div class="mt-4">
                    <x-label for="password" value="{{ __('Password') }}" />
                    <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                </div>

                <div class="mt-4">
                    <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
                    <x-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <div class="mt-2 text-right">
                        <button
                            type="button"
                            class="text-sm auth-link underline focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 focus:ring-offset-[#0a0a0a]"
                            data-password-toggle
                            data-targets="#password,#password_confirmation"
                            data-show-label="{{ __('Show password') }}"
                            data-hide-label="{{ __('Hide password') }}"
                        >
                            {{ __('Show password') }}
                        </button>
                    </div>
                </div>

                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                    <div class="mt-4">
                        <x-label for="terms">
                            <div class="flex items-center">
                                <x-checkbox name="terms" id="terms" required />

                                <div class="ms-2">
                                    {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                            'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline text-sm auth-link rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 focus:ring-offset-[#0a0a0a]">'.__('Terms of Service').'</a>',
                                            'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline text-sm auth-link rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 focus:ring-offset-[#0a0a0a]">'.__('Privacy Policy').'</a>',
                                    ]) !!}
                                </div>
                            </div>
                        </x-label>
                    </div>
                @endif

                <div class="flex items-center justify-between mt-4 border-t border-dashed border-[#3E3E3A] pt-6">
                    <a class="underline text-sm auth-link rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 focus:ring-offset-[#0a0a0a]" href="{{ route('login') }}">
                        {{ __('Login') }}
                    </a>

                    <x-button>
                        {{ __('Register') }}
                    </x-button>
                </div>
            </form>

            @once
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const toggle = document.querySelector('[data-password-toggle]');
                        if (!toggle) {
                            return;
                        }

                        const selectors = (toggle.dataset.targets || '')
                            .split(',')
                            .map(selector => selector.trim())
                            .filter(Boolean);

                        const inputs = selectors
                            .map(selector => document.querySelector(selector))
                            .filter(Boolean);

                        if (inputs.length === 0) {
                            return;
                        }

                        const showLabel = toggle.dataset.showLabel || '{{ __('Show password') }}';
                        const hideLabel = toggle.dataset.hideLabel || '{{ __('Hide password') }}';
                        let visible = false;

                        toggle.addEventListener('click', function () {
                            visible = !visible;
                            inputs.forEach((input) => {
                                input.setAttribute('type', visible ? 'text' : 'password');
                            });
                            toggle.textContent = visible ? hideLabel : showLabel;
                        });
                    });
                </script>
            @endonce
        </x-authentication-card>
    </div>
</x-base-layout>
