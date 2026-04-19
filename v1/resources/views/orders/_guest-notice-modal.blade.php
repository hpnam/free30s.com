<div
    class="fixed inset-0 z-50 hidden"
    data-role="guest-notice-modal"
    role="dialog"
    aria-modal="true"
    aria-hidden="true"
>
    <div class="absolute inset-0 orders-modal-backdrop" data-role="guest-notice-backdrop"></div>
    <div class="relative z-10 flex min-h-screen items-center justify-center p-4 sm:p-6">
        <div class="orders-modal-surface w-full max-w-sm sm:max-w-md rounded-lg px-5 py-6 sm:p-6 shadow-xl">
            <div class="space-y-6">
                <div class="flex items-start justify-between gap-4">
                    <h3 class="text-lg font-semibold text-gray-900">
                        {{ __('LOG IN NOW TO UNLOCK THE ENHANCED EXPERIENCE!') }}
                    </h3>
                    <button
                        type="button"
                        class="text-gray-500 hover:text-gray-900 focus:outline-none"
                        data-role="guest-notice-close"
                        aria-label="{{ __('Close') }}"
                    >
                        &times;
                    </button>
                </div>
                <div class="space-y-4 text-sm text-gray-700">
                    <p class="leading-relaxed" data-role="guest-notice-message">
                        {{ __('fast_sampling.guest_notice') }}
                    </p>
                </div>
                <div class="border-t orders-divider my-4"></div>
                <div class="flex justify-end gap-3">
                    @if (Route::has('login'))
                        <a
                            href="{{ route('login') }}"
                            class="orders-primary-button rounded-md"
                            data-role="guest-notice-login"
                        >
                            {{ __('Log in to your account') }}
                        </a>
                    @endif
                    <button
                        type="button"
                        class="orders-secondary-button rounded-md"
                        data-role="guest-notice-close"
                    >
                        {{ __('Close') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
