<div
    class="fixed inset-0 z-50 hidden"
    data-role="service-details-modal"
    role="dialog"
    aria-modal="true"
    aria-hidden="true"
>
    <div class="absolute inset-0 orders-modal-backdrop" data-role="service-details-backdrop"></div>
    <div class="relative z-10 flex min-h-screen items-center justify-center p-4 sm:p-6">
        <div class="orders-modal-surface w-full max-w-sm sm:max-w-md rounded-lg px-5 py-6 sm:p-6 shadow-xl">
            <div class="space-y-6">
                <div class="flex items-start justify-between gap-4">
                    <h3 class="text-lg font-semibold text-gray-900" data-role="service-modal-title"></h3>
                    <button
                        type="button"
                        class="text-gray-500 hover:text-gray-900 focus:outline-none"
                        data-role="service-modal-close"
                        aria-label="{{ __('Close') }}"
                    >
                        &times;
                    </button>
                </div>
                <div class="space-y-4 text-sm text-gray-700">
                    <div class="whitespace-pre-line leading-relaxed mb-4" data-role="service-modal-description"></div>
                    <div class="text-sm text-gray-600 uppercase">
                        <span class="font-medium">{{ __('orders.unit_price') }}:</span>
                        <span data-role="service-modal-price"></span>
                    </div>
                </div>
                <div class="border-t orders-divider my-4"></div>
                <div class="flex justify-end">
                    <button
                        type="button"
                        class="orders-secondary-button rounded-md"
                        data-role="service-modal-close"
                    >
                        {{ __('Close') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
