<x-base-layout variant="guest" wrapper-class="min-h-screen flex flex-col app-shell" main-class="flex-1 flex items-center justify-center px-4 py-10">
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Đăng nhập để tiếp tục') }}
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

            .social-login-button {
                display: flex;
                align-items: center;
                justify-content: flex-start;
                width: 100%;
                height: 2.5rem;
                border-radius: 0;
                overflow: hidden;
                font-size: 0.85rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.4px;
                color: #ffffff;
                transition: filter 0.2s ease, transform 0.2s ease;
            }

            .social-login-button:hover {
                filter: brightness(1.08);
            }

            .social-login-button:focus-visible {
                outline: 2px solid rgba(255, 255, 255, 0.8);
                outline-offset: 2px;
            }

            .social-login-button span.social-icon {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 2.75rem;
                height: 100%;
                font-size: 1.1rem;
                font-weight: 700;
            }

            .social-login-button span.social-label {
                flex: 1;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                height: 100%;
                padding: 0 0.75rem;
                line-height: 1.1;
            }

            .social-login-button.facebook {
                background-color: #3b5998;
            }

            .social-login-button.facebook span.social-icon {
                background-color: #2f4b89;
            }

            .social-login-button.google {
                background-color: #db4437;
            }

            .social-login-button.google span.social-icon {
                background-color: #c23321;
            }

            .social-login-button.linkedin {
                background-color: #0077b5;
            }

            .social-login-button.linkedin span.social-icon {
                background-color: #045f90;
            }
        </style>
    @endonce

    <div class="w-full flex flex-col gap-10">
        <div class="w-full">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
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

        <div class="w-full">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-center">
                    <x-authentication-card wide class="w-full max-w-5xl">
                        <div class="space-y-6 md:space-y-0 md:grid md:grid-cols-2 md:gap-6 xl:grid-cols-2">
                            <div class="md:col-span-1 md:pr-8 md:flex md:flex-col">
                                <x-validation-errors class="mt-4 mb-4" />

                                @session('status')
                                    <div class="mb-4 font-medium text-sm text-green-600">
                                        {{ $value }}
                                    </div>
                                @endsession

                                <form method="POST" action="{{ route('login') }}" class="w-full">
                                    @csrf

                                    <div>
                                        <x-label for="email" value="{{ __('Email') }}" />
                                        <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                                    </div>

                                    <div class="mt-4">
                                        <x-label for="password" value="{{ __('Password') }}" />
                                        <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
                                    </div>

                                    <div class="mt-4 flex flex-wrap items-center gap-4">
                                        <label for="remember_me" class="flex items-center flex-1">
                                            <x-checkbox id="remember_me" name="remember" />
                                            <span class="ms-2 text-sm auth-muted">{{ __('Remember me') }}</span>
                                        </label>

                                        @if (Route::has('password.request'))
                                            <a class="shrink-0 flex ms-auto underline text-sm auth-link rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 focus:ring-offset-[#0a0a0a]" href="{{ route('password.request') }}">
                                                {{ __('Forgot your password?') }}
                                            </a>
                                        @endif
                                    </div>

                                    <div class="flex items-center justify-between mt-6 border-dashed border-t border-[#3E3E3A] pt-6">
                                        @if (Route::has('register'))
                                            <a class="underline text-sm auth-link rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 focus:ring-offset-[#0a0a0a]" href="{{ route('register') }}">
                                                {{ __('Register') }}
                                            </a>
                                        @endif

                                        <x-button>
                                            {{ __('Log in') }}
                                        </x-button>
                                    </div>
                                </form>
                            </div>

                            @if (Route::has('social.redirect'))
                                <div class="md:col-span-1 md:pl-10 md:flex md:flex-col p-6 pt-8 pb-8 bg-[#0A0A0A]">

                                    <div class="mt-6 flex flex-col gap-3">
                                        <a href="{{ route('social.redirect', 'google') }}" class="social-login-button google">
                                            <span class="social-icon">g+</span>
                                            <span class="social-label">{{ __('Login with Google') }}</span>
                                        </a>
                                        <a href="{{ route('social.redirect', 'facebook') }}" class="social-login-button facebook">
                                            <span class="social-icon">f</span>
                                            <span class="social-label">{{ __('Login with Facebook') }}</span>
                                        </a>
                                        <a href="{{ route('social.redirect', 'linkedin') }}" class="social-login-button linkedin">
                                            <span class="social-icon">in</span>
                                            <span class="social-label">{{ __('Login with LinkedIn') }}</span>
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </x-authentication-card>
                </div>
            </div>
        </div>
    </div>
</x-base-layout>
