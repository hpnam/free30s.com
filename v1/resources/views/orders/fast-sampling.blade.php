<x-base-layout>
    @php
        $fastsamplingServices = $fastsamplingServices ?? [];
        $defaultFastSamplingQuantity = collect($fastsamplingServices)
            ->pluck('quantity')
            ->filter(static fn ($value) => $value !== null)
            ->first() ?? 100;
    @endphp
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-gray-900 leading-tight">
            {{ __('Free experience with Free30s — smooth performance, no ads, and unlimited usage') }}
        </h2>
    </x-slot>

    @include('orders._light-theme')

    @push('styles')
        <style>
            main[data-fast-sampling="true"] {
                position: relative;
                isolation: isolate;
                overflow: visible;
            }

            main[data-fast-sampling="true"]::before {
                content: none;
            }
        </style>
    @endpush

    @once
        <style>
            .tiktok-text-shadow {
                font: 900 clamp(22px, 4.5vw, 30px) / 1.05 "Inter", system-ui;
                color: #111111;
                letter-spacing: 0.5px;
            }

            .app-dark .tiktok-text-shadow {
                color: #ffffff;
            }

            @media (max-width: 640px) {
                .tiktok-text-shadow {
                    font-size: clamp(18px, 6.5vw, 26px);
                    line-height: 1.12;
                }
            }

            .fast-sampling-highlight {
                display: flex;
                justify-content: left;
                min-height: 15px;
            }

            .app-dark .fast-sampling-highlight {
                
            }

            #fast-sampling-slider {
                display: flex;
                justify-content: left;
                min-height: 15px;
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
                70% {
                    transform: translateY(0);
                }
                80% {
                    transform: translateY(0);
                }
                100% {
                    transform: translateY(0);
                    opacity: 0;
                }
            }

            .animate-fast-sampling-arrow {
                animation: fast-sampling-arrow 2.6s cubic-bezier(0.32, 0.72, 0.35, 1) infinite;
            }

            @keyframes fast-sampling-slide-in-out {
                0% {
                    transform: translateX(100%);
                    opacity: 0;
                }
                10% {
                    transform: translateX(-15px);
                    opacity: 1;
                }
                15% {
                    transform: translateX(0);
                    opacity: 1;
                }
                20% {
                    transform: translateX(0);
                    opacity: 1;
                }
                80% {
                    transform: translateX(0);
                    opacity: 1;
                }
                100% {
                    transform: translateX(-100%);
                    opacity: 0;
                }
            }

            .animate-fast-sampling-slide {
                animation: fast-sampling-slide-in-out 6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            }

            .fs-pray {
                position: fixed;
                display: grid;
                place-items: center;
                width: var(--size, 36px);
                height: var(--size, 36px);
                font-size: calc(var(--size, 36px) - 2px);
                transform: translate3d(0, 0, 0) scale(var(--scale, 1)) rotate(var(--rot, 0deg));
                opacity: var(--opacity, 0.95);
                transition:
                    transform var(--dur, 900ms) var(--ease, cubic-bezier(0.2, 0.8, 0.2, 1)) var(--delay, 0ms),
                    opacity var(--fade, 700ms) linear var(--delay2, 0ms),
                    filter var(--dur, 900ms) linear var(--delay, 0ms);
                pointer-events: none;
                user-select: none;
                text-shadow: 0 2px 10px rgba(255, 230, 120, 0.3);
                z-index: 60;
                filter: drop-shadow(0 4px 10px rgba(255, 240, 200, 0.35));
            }

            .fs-pray.fly {
                transform:
                    translate3d(var(--tx, 0px), var(--ty, 0px), 0)
                    scale(var(--endScale, 0.55)) rotate(calc(var(--rot, 0deg) + var(--spin, 0deg)));
                opacity: 0;
                filter: brightness(1.17) blur(0.4px);
            }

            @media (prefers-reduced-motion: reduce) {
                .fs-pray {
                    transition: none;
                }
            }
        </style>
    @endonce

    <div class="orders-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-12 text-center text-gray-900" style="padding-bottom: 0">
                <p class="tiktok-text-shadow uppercase tracking-widest flex items-center justify-center gap-2">
                    <span class="inline-flex animate-bounce">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5 text-[#FF4433]" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2l2.09 6.42H21l-5.45 3.96 2.09 6.42L12 14.83 6.36 18.8l2.09-6.42L3 8.42h6.91z" />
                            <path d="M6 3l1.2 3.6H11L7.6 8.4 8.8 12 6 9.8 3.2 12 4.4 8.4 1 6.6h3.8z" opacity="0.55" />
                        </svg>
                    </span>
                    {{ __('GET 200 FREE TIKTOK VIEWS WITH JUST A FEW CLICKS!') }}
                </p>
                <p class="mt-3 text-lg text-shadow-lg/30 font-medium flex items-center justify-center gap-2">
                    <span class="inline-flex animate-pulse">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5 text-[#69C9D0]" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M2 12l6 1.5L9.5 22l3-6.5L22 12 9.5 2z" />
                            <path d="M4 10l2 0.5L7 15l1.5-3.5L14 10 7 5z" opacity="0.4" />
                        </svg>
                    </span>
                    {{ __("EXPERIENCE IT NOW BEFORE IT'S TOO LATE") }}
                </p>
            </div>
        </div>
    </div>

    <div class="pt-8 py-0 sm:pb-8">
        <div class="max-w-7xl mx-auto px-0 sm:px-6 lg:px-8">
            <div class="orders-surface">
                <div class="p-6 lg:p-8 orders-card">
                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 border border-green-300 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 p-4 bg-red-100 text-red-700 border border-red-300 rounded">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 text-red-700 border border-red-300 rounded">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @php
                        $recaptchaSiteKey = config('services.recaptcha.site_key');
                        $recaptchaAction = $recaptchaAction ?? 'submit_order';
                    @endphp

                    <form
                        id="booster-order-form"
                        method="POST"
                        action="{{ route('orders.store') }}"
                        class="space-y-6"
                        data-recaptcha-key="{{ $recaptchaSiteKey ?? '' }}"
                        data-guest-notice="{{ auth()->check() ? '' : __('fast_sampling.guest_notice') }}"
                        data-recaptcha-load-error="{{ __('fast_sampling.recaptcha_load_error') }}"
                        data-recaptcha-verify-error="{{ __('fast_sampling.recaptcha_verify_error') }}"
                        data-countdown-template="{{ __('fast_sampling.countdown_template') }}"
                        data-verifying-label="{{ __('fast_sampling.verifying_label') }}"
                        data-default-quantity="{{ $defaultFastSamplingQuantity }}"
                    >
                        @csrf
                        <input type="hidden" name="redirect_to" value="fast-sampling">

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Service -->
                            <div data-role="service-field">
                                <label for="service_code" class="block text-xs uppercase tracking-wide orders-muted-label">{{ __('Service') }}</label>
                                <div class="mt-1 space-y-2">
                                    <div class="relative" data-role="service-autocomplete">
                                        <input
                                            type="text"
                                            class="orders-input pr-10"
                                            placeholder="{{ __('Search service by name or code...') }}"
                                            autocomplete="off"
                                            data-role="service-search"
                                            data-no-results="{{ __('No services found.') }}"
                                            data-max-results="8"
                                            aria-label="{{ __('Search service by name or code') }}"
                                        />
                                        <button
                                            type="button"
                                            class="orders-autocomplete-clear"
                                            data-role="service-clear"
                                            aria-label="{{ __('Clear selected service') }}"
                                        >
                                            &times;
                                        </button>
                                        <div class="orders-autocomplete-panel hidden" data-role="service-results" role="listbox"></div>
                                    </div>

                                    <select name="service_code" id="service_code" required class="orders-input" data-role="service-select">
                                        <option value="">-- {{ __('Select a service') }} --</option>
                                        @foreach($services as $service)
                                            <option
                                                value="{{ $service->code }}"
                                                data-name="{{ $service->name }}"
                                                data-price="{{ $service->unit_price }}"
                                                data-description="{{ e($service->description) }}"
                                                @selected(old('service_code') == $service->code)
                                            >{{ $service->name }} - {{ number_format($service->unit_price, 2) }} {{ __('currency.xu') }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button
                                    type="button"
                                    class="mt-2 text-xs font-semibold text-indigo-600 hover:text-indigo-500 focus:outline-none hidden"
                                    data-role="service-details-trigger"
                                >
                                    {{ __('orders.view_details') }}
                                </button>
                                <x-input-error for="service_code" class="mt-2" />
                            </div>

                            <!-- URL -->
                            <div>
                                <label for="url" class="block text-xs uppercase tracking-wide orders-muted-label">{{ __('URL') }}</label>
                                <x-input id="url" class="orders-input mt-1" type="url" name="url" :value="old('url')" required />
                            </div>

                            <!-- Quantity -->
                            <div>
                                <label for="quantity" class="block text-xs uppercase tracking-wide orders-muted-label">{{ __('Quantity') }}</label>
                                <x-input
                                    id="quantity"
                                    class="orders-input mt-1"
                                    type="number"
                                    name="quantity"
                                    :value="old('quantity', 100)"
                                    min="1"
                                    :readonly="auth()->guest()"
                                    data-role="fixed-quantity"
                                />
                                <div class="mt-2 flex flex-wrap gap-2">
                                    @foreach([100, 200, 300, 500, 1000, 2000] as $amount)
                                        <button type="button" class="quantity-shortcut orders-chip-button" data-amount="{{ $amount }}">
                                            {{ number_format($amount) }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Total Price -->
                        <input type="hidden" name="total_price" id="total_price_input" value="0">
                        <div class="space-y-4">
                            <div class="flex justify-between items-center py-2">
                                <label for="total_price_input" class="text-sm text-gray-600 uppercase tracking-wider">
                                    {{ __('Total') }}
                                </label>
                                
                                <div class="text-right">
                                     <span class="text-gray-900">
                                        <span class="mr-2" style="text-decoration-line: line-through;"><span id="total_price_original_text" class="font-bold">0.00</span> {{ __('currency.xu') }} </span>
                                        <span id="total_price_text">0.00</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="border-t orders-divider my-4"></div>

                        @if ($recaptchaSiteKey)
                            <input type="hidden" name="g-recaptcha-response" id="recaptcha_token">
                        @else
                            <p class="text-sm text-red-600">
                                {{ __('reCAPTCHA is not configured. Please contact the administrator.') }}
                            </p>
                        @endif

                        <div class="flex items-center justify-between gap-6">
                            <div class="fast-sampling-highlight flex-1 min-w-0">
                                @php
                                    $fastSamplingMessages = [
                                    __('Smooth experience'),
                                    __('Views start instantly'),
                                    __('24/7 issue support'),
                                    __('No waiting'),
                                    __('No captcha required'),
                                    __('Unlimited quantity'),
                                    ];
                                @endphp
                                <div class="mx-auto flex h-20 w-full tracking-wide">
                                    <div
                                        id="fast-sampling-slider"
                                        class="relative flex h-full w-full"
                                        aria-live="polite"
                                        data-messages='@json($fastSamplingMessages)'
                                        data-fallback-message="{{ __('fast_sampling.fallback_message') }}"
                                    ></div>
                                </div>
                            </div>
                            <div class="shrink-0 flex items-center justify-end">
                                <button type="submit" data-role="order-submit" class="orders-primary-button rounded-md focus:outline-none focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                                    {{ __('Place Order') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('orders._service-detail-modal')
    @include('orders._guest-notice-modal')

    @push('scripts')
    @if (!empty($recaptchaSiteKey))
        <script src="https://www.google.com/recaptcha/api.js?render={{ $recaptchaSiteKey }}" async defer></script>
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mainElement = document.querySelector('main');

            if (mainElement) {
                mainElement.setAttribute('data-fast-sampling', 'true');
                mainElement.setAttribute('data-orders-surface', 'true');
            }

            const orderForm = document.getElementById('booster-order-form');
            const serviceSelect = document.getElementById('service_code');
            const quantityInput = document.getElementById('quantity');
            const quantityShortcuts = document.querySelectorAll('.quantity-shortcut');
            const totalPriceText = document.getElementById('total_price_text');
            const totalPriceOriginalText = document.getElementById('total_price_original_text');
            const totalPriceInput = document.getElementById('total_price_input');
            const recaptchaTokenInput = document.getElementById('recaptcha_token');
            const recaptchaSiteKey = orderForm?.dataset.recaptchaKey || '';
            const sliderRoot = document.getElementById('fast-sampling-slider');
            const sliderFallbackMessage = sliderRoot?.dataset.fallbackMessage || 'Fast sampling is ready';
            const defaultQuantityFromDataset = Number.parseInt(orderForm?.dataset.defaultQuantity ?? '', 10);
            const DEFAULT_QUANTITY = !Number.isNaN(defaultQuantityFromDataset) && defaultQuantityFromDataset > 0
                ? defaultQuantityFromDataset
                : 100;
            const ORDER_SUBMIT_DELAY_SECONDS = 3;
            const ORDER_SUBMIT_DELAY_MS = ORDER_SUBMIT_DELAY_SECONDS * 1000;
            const guestNotice = orderForm?.dataset.guestNotice || '';
            const recaptchaLoadError = orderForm?.dataset.recaptchaLoadError || '';
            const recaptchaVerifyError = orderForm?.dataset.recaptchaVerifyError || '';
            const countdownTemplate = orderForm?.dataset.countdownTemplate || 'Submitting in :seconds seconds…';
            const verifyingLabel = orderForm?.dataset.verifyingLabel || 'Verifying...';
            const RECAPTCHA_ACTION = @json($recaptchaAction);
            const CURRENCY_LABEL = @json(__('currency.xu'));
            const fastsamplingServices = @json($fastsamplingServices);
            const serviceDetailsTrigger = document.querySelector('[data-role="service-details-trigger"]');
            const serviceDetailsModal = document.querySelector('[data-role="service-details-modal"]');
            const modalTitle = serviceDetailsModal ? serviceDetailsModal.querySelector('[data-role="service-modal-title"]') : null;
            const modalDescription = serviceDetailsModal ? serviceDetailsModal.querySelector('[data-role="service-modal-description"]') : null;
            const modalPrice = serviceDetailsModal ? serviceDetailsModal.querySelector('[data-role="service-modal-price"]') : null;
            const modalBackdrop = serviceDetailsModal ? serviceDetailsModal.querySelector('[data-role="service-details-backdrop"]') : null;
            const modalCloseButtons = serviceDetailsModal ? serviceDetailsModal.querySelectorAll('[data-role="service-modal-close"]') : [];
            const noDescriptionFallback = @json(__('orders.no_description'));

            function initServiceAutocomplete(root = document, currencyLabelText = '') {
                const containers = root.querySelectorAll('[data-role="service-field"]');

                containers.forEach((container, containerIndex) => {
                    if (container.dataset.autocompleteInitialized === 'true') {
                        return;
                    }

                    const select = container.querySelector('[data-role="service-select"]');
                    const searchInput = container.querySelector('[data-role="service-search"]');
                    const resultsPanel = container.querySelector('[data-role="service-results"]');
                    const clearButton = container.querySelector('[data-role="service-clear"]');

                    if (!select || !searchInput || !resultsPanel) {
                        return;
                    }

                    container.dataset.autocompleteInitialized = 'true';

                    if (!resultsPanel.id) {
                        resultsPanel.id = `service-autocomplete-panel-${containerIndex}`;
                    }

                    searchInput.setAttribute('role', 'combobox');
                    searchInput.setAttribute('aria-expanded', 'false');
                    searchInput.setAttribute('aria-autocomplete', 'list');
                    searchInput.setAttribute('aria-controls', resultsPanel.id);

                    const services = Array.from(select.options)
                        .filter(option => option.value)
                        .map(option => ({
                            code: option.value,
                            name: option.dataset.name || option.textContent.trim(),
                            description: option.dataset.description || '',
                            unitPrice: Number.parseFloat(option.dataset.price) || 0,
                        }));

                    const noResultsText = searchInput.dataset.noResults || 'No services found.';
                    const maxResults = Number.parseInt(searchInput.dataset.maxResults || '8', 10) || 8;
                    let currentResults = [];
                    let highlightedIndex = -1;

                    const hidePanel = () => {
                        resultsPanel.classList.add('hidden');
                        searchInput.setAttribute('aria-expanded', 'false');
                    };

                    const showPanel = () => {
                        resultsPanel.classList.remove('hidden');
                        searchInput.setAttribute('aria-expanded', 'true');
                    };

                    const highlightOption = (index) => {
                        const options = resultsPanel.querySelectorAll('[data-role="service-option"]');
                        options.forEach((option, optionIndex) => {
                            if (optionIndex === index) {
                                option.classList.add('active');
                                option.setAttribute('aria-selected', 'true');
                                option.scrollIntoView({ block: 'nearest' });
                            } else {
                                option.classList.remove('active');
                                option.setAttribute('aria-selected', 'false');
                            }
                        });
                        highlightedIndex = index;
                    };

                    const formatDisplayValue = (service) => `${service.name} (${service.code})`;

                    const applySelection = (service) => {
                        select.value = service.code;
                        searchInput.value = formatDisplayValue(service);
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                        hidePanel();
                    };

                    const renderResults = (items) => {
                        currentResults = items;
                        highlightedIndex = -1;
                        resultsPanel.innerHTML = '';

                        if (items.length === 0) {
                            const emptyState = document.createElement('div');
                            emptyState.className = 'orders-autocomplete-empty';
                            emptyState.textContent = noResultsText;
                            resultsPanel.appendChild(emptyState);
                            showPanel();
                            return;
                        }

                        items.forEach((service) => {
                            const button = document.createElement('button');
                            button.type = 'button';
                            button.className = 'orders-autocomplete-option';
                            button.setAttribute('data-role', 'service-option');
                            button.setAttribute('role', 'option');
                            button.innerHTML = `
                                <span class="orders-autocomplete-option-primary">${service.name}</span>
                                <span class="orders-autocomplete-option-meta">${service.code} • ${service.unitPrice.toFixed(2)} ${currencyLabelText}</span>
                            `;
                            button.addEventListener('mousedown', (event) => event.preventDefault());
                            button.addEventListener('click', () => applySelection(service));
                            resultsPanel.appendChild(button);
                        });

                        showPanel();
                    };

                    const filterResults = (query) => {
                        const normalized = query.trim().toLowerCase();

                        if (normalized.length === 0) {
                            renderResults(services.slice(0, maxResults));
                            return;
                        }

                        const matches = services
                            .filter(service =>
                                service.name.toLowerCase().includes(normalized) ||
                                service.code.toLowerCase().includes(normalized)
                            )
                            .slice(0, maxResults);

                        renderResults(matches);
                    };

                    const resetSelection = () => {
                        select.value = '';
                        searchInput.value = '';
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    };

                    searchInput.addEventListener('focus', () => {
                        filterResults(searchInput.value);
                    });

                    searchInput.addEventListener('input', () => {
                        if (searchInput.value.trim() === '') {
                            resetSelection();
                        } else {
                            select.value = '';
                            select.dispatchEvent(new Event('change', { bubbles: true }));
                        }

                        filterResults(searchInput.value);
                    });

                    searchInput.addEventListener('keydown', (event) => {
                        if (resultsPanel.classList.contains('hidden')) {
                            return;
                        }

                        if (event.key === 'ArrowDown') {
                            event.preventDefault();
                            if (currentResults.length === 0) {
                                return;
                            }
                            const nextIndex = highlightedIndex + 1 >= currentResults.length ? 0 : highlightedIndex + 1;
                            highlightOption(nextIndex);
                        } else if (event.key === 'ArrowUp') {
                            event.preventDefault();
                            if (currentResults.length === 0) {
                                return;
                            }
                            const prevIndex = highlightedIndex - 1 < 0 ? currentResults.length - 1 : highlightedIndex - 1;
                            highlightOption(prevIndex);
                        } else if (event.key === 'Enter') {
                            if (highlightedIndex >= 0 && currentResults[highlightedIndex]) {
                                event.preventDefault();
                                applySelection(currentResults[highlightedIndex]);
                            }
                        } else if (event.key === 'Escape') {
                            hidePanel();
                        }
                    });

                    document.addEventListener('click', (event) => {
                        if (!container.contains(event.target)) {
                            hidePanel();
                        }
                    });

                    if (clearButton) {
                        clearButton.addEventListener('click', (event) => {
                            event.preventDefault();
                            resetSelection();
                            filterResults('');
                            hidePanel();
                            searchInput.focus();
                        });
                    }

                    select.addEventListener('change', () => {
                        const selectedOption = select.options[select.selectedIndex];
                        if (!selectedOption || !selectedOption.value) {
                            searchInput.value = '';
                            return;
                        }

                        const matchedService = services.find(service => service.code === selectedOption.value);
                        if (matchedService) {
                            searchInput.value = formatDisplayValue(matchedService);
                        }
                    });

                    const initialOption = select.options[select.selectedIndex];
                    if (initialOption && initialOption.value) {
                        const selectedService = services.find(service => service.code === initialOption.value);
                        if (selectedService) {
                            searchInput.value = formatDisplayValue(selectedService);
                        }
                    }

                    hidePanel();
                });
            }

            initServiceAutocomplete(document, CURRENCY_LABEL);

            const guestNoticeModal = document.querySelector('[data-role="guest-notice-modal"]');
            const guestNoticeBackdrop = guestNoticeModal ? guestNoticeModal.querySelector('[data-role="guest-notice-backdrop"]') : null;
            const guestNoticeCloseButtons = guestNoticeModal ? guestNoticeModal.querySelectorAll('[data-role="guest-notice-close"]') : [];
            const guestNoticeMessage = guestNoticeModal ? guestNoticeModal.querySelector('[data-role="guest-notice-message"]') : null;
            const isGuest = Boolean(guestNotice);

            const submitButton = orderForm ? orderForm.querySelector('[data-role="order-submit"]') : null;
            const urlInputField = orderForm ? orderForm.querySelector('input[name="url"]') : null;
            const opacityInput = document.getElementById('opacity');
            const PRAYER_WAVE_COUNT = 100;
            const PRAYER_STAGE = document.body;
            const PRAYER_ICON = '🍀';
            const PRAYER_EASES = [
                'cubic-bezier(.16,.84,.22,1.02)',
                'cubic-bezier(.22,.68,0,1.01)',
                'cubic-bezier(.2,.8,.2,1)'
            ];
            let countdownTimeoutId = null;
            let countdownIntervalId = null;

            const getServiceConfig = (code) => {
                if (!code || !fastsamplingServices || typeof fastsamplingServices !== 'object') {
                    return null;
                }

                const config = fastsamplingServices[code];

                if (!config || typeof config !== 'object') {
                    return null;
                }

                return config;
            };

            const resolveServiceQuantity = (code) => {
                if (!code) {
                    return null;
                }

                const config = getServiceConfig(code);

                if (config && Object.prototype.hasOwnProperty.call(config, 'quantity')) {
                    const quantityValue = Number(config.quantity);

                    if (!Number.isNaN(quantityValue) && quantityValue > 0) {
                        return Math.round(quantityValue);
                    }
                }

                return DEFAULT_QUANTITY;
            };

            const resolveConfigQuantity = (code) => {
                if (!code) {
                    return 0;
                }

                const config = getServiceConfig(code);

                if (!config || !Object.prototype.hasOwnProperty.call(config, 'quantity')) {
                    return 0;
                }

                const numericValue = Number(config.quantity);

                if (Number.isNaN(numericValue) || numericValue <= 0) {
                    return 0;
                }

                return Math.round(numericValue);
            };

            const resolveServiceOpacity = (code) => {
                if (!code) {
                    return null;
                }

                const config = getServiceConfig(code);

                if (!config || !Object.prototype.hasOwnProperty.call(config, 'opacity')) {
                    return null;
                }

                return config.opacity;
            };

            const formatCountdownLabel = (seconds) => {
                if (!countdownTemplate.includes(':seconds')) {
                    return countdownTemplate;
                }

                return countdownTemplate.replace(':seconds', seconds);
            };

            if (sliderRoot) {
                const FALLBACK_MESSAGES = [sliderFallbackMessage];
                let sliderMessages;

                try {
                    sliderMessages = JSON.parse(sliderRoot.dataset.messages || '[]');
                } catch (error) {
                    sliderMessages = [];
                }

                if (!Array.isArray(sliderMessages) || sliderMessages.length === 0) {
                    sliderMessages = FALLBACK_MESSAGES;
                }

                let sliderIndex = 0;
                const SLIDER_INTERVAL_MS = 6000;

                const renderNextSlide = () => {
                    if (!sliderRoot || sliderMessages.length === 0) {
                        return;
                    }

                    const slide = document.createElement('div');
                    slide.className = 'absolute top-1/2 -translate-y-1/2 transform whitespace-nowrap text-left animate-fast-sampling-slide';
                    slide.textContent = sliderMessages[sliderIndex];

                    sliderRoot.innerHTML = '';
                    sliderRoot.appendChild(slide);

                    sliderIndex = (sliderIndex + 1) % sliderMessages.length;
                };

                renderNextSlide();
                window.setInterval(renderNextSlide, SLIDER_INTERVAL_MS);
            }

            const randomInt = (min, max) => Math.floor(Math.random() * (max - min + 1)) + min;
            const randomFloat = (min, max) => Math.random() * (max - min) + min;

            const createPrayerParticle = () => {
                if (!PRAYER_STAGE) {
                    return null;
                }

                const element = document.createElement('div');
                element.className = 'fs-pray';
                element.textContent = PRAYER_ICON;
                PRAYER_STAGE.appendChild(element);

                const size = randomInt(10, 40);
                const rotation = randomInt(-15, 15);
                const scale = randomFloat(0.9, 1.2);
                const opacity = randomFloat(0.2, 0.6);
                const widthLimit = Math.max(window.innerWidth - size, 0);
                const heightLimit = Math.max(window.innerHeight - size, 0);
                const left = randomInt(0, widthLimit);
                const top = randomInt(0, heightLimit);

                element.style.setProperty('--size', `${size}px`);
                element.style.setProperty('--rot', `${rotation}deg`);
                element.style.setProperty('--scale', scale.toFixed(2));
                element.style.setProperty('--opacity', opacity.toFixed(2));
                element.style.left = `${left}px`;
                element.style.top = `${top}px`;
                element.dataset.left = String(left);
                element.dataset.top = String(top);

                element.addEventListener('transitionend', (event) => {
                    if (event.propertyName === 'transform' && element.classList.contains('fly')) {
                        element.remove();
                    }
                });

                window.setTimeout(() => element.remove(), 2200);

                return element;
            };

            const launchPrayerWave = (targetElement, count = PRAYER_WAVE_COUNT) => {
                if (!targetElement) {
                    return;
                }

                const items = Array.from({ length: count }, createPrayerParticle).filter(Boolean);

                if (items.length === 0) {
                    return;
                }

                const targetRect = targetElement.getBoundingClientRect();
                const targetX = targetRect.left + targetRect.width / 2;
                const targetY = targetRect.top + targetRect.height / 2;

                items.forEach((element, index) => {
                    const left = parseFloat(element.dataset.left || '0');
                    const top = parseFloat(element.dataset.top || '0');
                    const centerX = left + element.offsetWidth / 2;
                    const centerY = top + element.offsetHeight / 2;
                    const dx = targetX - centerX;
                    const dy = targetY - centerY;
                    const duration = randomInt(1200, 2800);
                    const delay = randomInt(100, 1000);
                    const fadeDelay = duration * 0.5 + delay;
                    const endScale = randomFloat(0.45, 0.75);
                    const spin = randomInt(-100, 100);

                    element.style.setProperty('--tx', `${dx}px`);
                    element.style.setProperty('--ty', `${dy}px`);
                    element.style.setProperty('--dur', `${duration}ms`);
                    element.style.setProperty('--delay', `${delay}ms`);
                    element.style.setProperty('--fade', `${Math.max(300, duration * 0.6)}ms`);
                    element.style.setProperty('--delay2', `${fadeDelay}ms`);
                    element.style.setProperty('--endScale', endScale.toFixed(2));
                    element.style.setProperty('--spin', `${spin}deg`);
                    element.style.setProperty('--ease', PRAYER_EASES[index % PRAYER_EASES.length]);
                });

                window.requestAnimationFrame(() => {
                    items.forEach((element) => element.classList.add('fly'));
                });
            };

            function clearCountdown() {
                if (countdownTimeoutId !== null) {
                    window.clearTimeout(countdownTimeoutId);
                    countdownTimeoutId = null;
                }

                if (countdownIntervalId !== null) {
                    window.clearInterval(countdownIntervalId);
                    countdownIntervalId = null;
                }
            }

            function handleEscapeKey(event) {
                if (event.key === 'Escape') {
                    closeServiceModal();
                }
            }

            function closeServiceModal() {
                if (!serviceDetailsModal) {
                    return;
                }

                serviceDetailsModal.classList.add('hidden');
                serviceDetailsModal.setAttribute('aria-hidden', 'true');
                document.removeEventListener('keydown', handleEscapeKey);
            }

            function handleGuestNoticeEscape(event) {
                if (event.key === 'Escape') {
                    closeGuestNoticeModal();
                }
            }

            function closeGuestNoticeModal() {
                if (!guestNoticeModal) {
                    return;
                }

                guestNoticeModal.classList.add('hidden');
                guestNoticeModal.setAttribute('aria-hidden', 'true');
                document.removeEventListener('keydown', handleGuestNoticeEscape);
            }

            function openGuestNoticeModal(message) {
                if (!guestNoticeModal) {
                    return;
                }

                if (guestNoticeMessage) {
                    guestNoticeMessage.textContent = message || '';
                }

                guestNoticeModal.classList.remove('hidden');
                guestNoticeModal.setAttribute('aria-hidden', 'false');
                document.addEventListener('keydown', handleGuestNoticeEscape);

                const focusTarget = guestNoticeModal.querySelector('[data-role="guest-notice-login"]')
                    || guestNoticeCloseButtons[guestNoticeCloseButtons.length - 1]
                    || null;

                if (focusTarget && typeof focusTarget.focus === 'function') {
                    focusTarget.focus();
                }
            }

            function openServiceModal(details) {
                if (!serviceDetailsModal) {
                    return;
                }

                if (modalTitle) {
                    modalTitle.textContent = details.name;
                }

                if (modalDescription) {
                    modalDescription.textContent = details.description || noDescriptionFallback;
                }

                if (modalPrice) {
                    modalPrice.textContent = `${details.unitPrice.toFixed(2)} ${CURRENCY_LABEL}`;
                }

                serviceDetailsModal.classList.remove('hidden');
                serviceDetailsModal.setAttribute('aria-hidden', 'false');
                document.addEventListener('keydown', handleEscapeKey);
            }

            function getSelectedServiceDetails() {
                if (!serviceSelect) {
                    return null;
                }

                const selectedOption = serviceSelect.selectedOptions[0];

                if (!selectedOption || !selectedOption.value) {
                    return null;
                }

                const optionName = selectedOption.dataset.name ? selectedOption.dataset.name.trim() : selectedOption.textContent.trim();

                return {
                    name: optionName,
                    description: selectedOption.dataset.description || '',
                    unitPrice: parseFloat(selectedOption.dataset.price) || 0
                };
            }

            function updateDetailsTrigger() {
                if (!serviceDetailsTrigger) {
                    return;
                }

                const details = getSelectedServiceDetails();

                if (!details) {
                    serviceDetailsTrigger.classList.add('hidden');
                    serviceDetailsTrigger.setAttribute('aria-hidden', 'true');
                    serviceDetailsTrigger.disabled = true;
                    return;
                }

                serviceDetailsTrigger.classList.remove('hidden');
                serviceDetailsTrigger.removeAttribute('aria-hidden');
                serviceDetailsTrigger.disabled = false;
            }

            function updateOpacityInput() {
                if (!opacityInput || !serviceSelect) {
                    return;
                }

                const selectedCode = serviceSelect.value;
                const opacityValue = resolveServiceOpacity(selectedCode);

                if (opacityValue === null || typeof opacityValue === 'undefined') {
                    opacityInput.value = '';
                    return;
                }

                const numericValue = Number(opacityValue);

                if (!Number.isNaN(numericValue)) {
                    const formattedValue = numericValue.toFixed(2).replace(/\.?0+$/, '');
                    opacityInput.value = formattedValue;
                    return;
                }

                opacityInput.value = String(opacityValue);
            }

            function calculateTotalPrice() {
                if (!serviceSelect) {
                    return;
                }

                updateOpacityInput();

                const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
                const selectedCode = selectedOption?.value || '';
                const hasSelection = selectedCode !== '';
                const price = parseFloat(selectedOption?.getAttribute('data-price')) || 0;
                const fallbackQuantity = hasSelection ? resolveServiceQuantity(selectedCode) : null;
                let inputQuantity = null;

                if (!isGuest && quantityInput) {
                    const parsedInput = Number.parseInt(quantityInput.value, 10);

                    if (!Number.isNaN(parsedInput) && parsedInput > 0) {
                        inputQuantity = parsedInput;
                    }
                }

                const isQuantityFocused = quantityInput && document.activeElement === quantityInput;
                const fallbackValue = fallbackQuantity ?? DEFAULT_QUANTITY;
                let effectiveQuantity = 0;

                if (hasSelection) {
                    if (isGuest) {
                        effectiveQuantity = fallbackValue;
                    } else if (inputQuantity !== null) {
                        effectiveQuantity = inputQuantity;
                    } else if (!isQuantityFocused) {
                        effectiveQuantity = fallbackValue;
                    } else {
                        effectiveQuantity = 0;
                    }
                }

                const totalPriceOriginal = price * effectiveQuantity;
                const promoQuantity = hasSelection ? resolveConfigQuantity(selectedCode) : 0;
                const fastSamplingPromo = price * promoQuantity;
                const totalPriceAfterPromo = Math.max(totalPriceOriginal - fastSamplingPromo, 0);
                const formattedOriginalTotal = totalPriceOriginal.toFixed(2);
                const formattedPromo = fastSamplingPromo.toFixed(2);
                const formattedFinalTotal = totalPriceAfterPromo.toFixed(2);

                if (totalPriceText) {
                    totalPriceText.textContent = `${formattedFinalTotal} ${CURRENCY_LABEL}`;
                }

                if (totalPriceOriginalText) {
                    totalPriceOriginalText.textContent = formattedOriginalTotal;
                }

                if (totalPriceInput) {
                    totalPriceInput.value = formattedFinalTotal;
                }

                if (typeof totalPricePromoValue !== 'undefined' && totalPricePromoValue) {
                    totalPricePromoValue.textContent = formattedPromo;
                }

                if (quantityInput) {
                    if (hasSelection) {
                        if (isGuest) {
                            quantityInput.value = fallbackValue;
                        } else if (inputQuantity === null && !isQuantityFocused) {
                            quantityInput.value = fallbackValue;
                        }
                    } else if (!isQuantityFocused) {
                        quantityInput.value = '';
                    }
                }

                updateDetailsTrigger();
            }

            function showGuestNotice(event) {
                if (!isGuest) {
                    return;
                }

                if (event) {
                    event.preventDefault();
                }

                calculateTotalPrice();

                openGuestNoticeModal(guestNotice);
            }

            function handleRecaptchaAndSubmit(originalLabel) {
                clearCountdown();

                const finalizeSubmit = (token = '') => {
                    if (recaptchaTokenInput) {
                        recaptchaTokenInput.value = token;
                    }

                    if (orderForm) {
                        orderForm.submit();
                    }
                };

                if (!recaptchaSiteKey) {
                    finalizeSubmit();
                    return;
                }

                if (typeof window.grecaptcha === 'undefined') {
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.textContent = originalLabel;
                    }

                    if (recaptchaLoadError) {
                        window.alert(recaptchaLoadError);
                    }
                    return;
                }

                try {
                    window.grecaptcha.ready(() => {
                        window.grecaptcha.execute(recaptchaSiteKey, { action: RECAPTCHA_ACTION })
                            .then((token) => {
                                finalizeSubmit(token);
                            })
                            .catch(() => {
                                if (submitButton) {
                                    submitButton.disabled = false;
                                    submitButton.textContent = originalLabel;
                                }

                                if (recaptchaVerifyError) {
                                    window.alert(recaptchaVerifyError);
                                }
                            });
                    });
                } catch (error) {
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.textContent = originalLabel;
                    }

                    if (recaptchaVerifyError) {
                        window.alert(recaptchaVerifyError);
                    }
                }
            }

            if (serviceSelect) {
                serviceSelect.addEventListener('change', () => {
                    if (quantityInput) {
                        const configQuantity = resolveConfigQuantity(serviceSelect.value);

                        if (configQuantity > 0) {
                            quantityInput.value = configQuantity;
                        } else if (!isGuest) {
                            quantityInput.value = '';
                        }
                    }

                    calculateTotalPrice();
                });
            }

            if (serviceDetailsTrigger) {
                serviceDetailsTrigger.addEventListener('click', () => {
                    const details = getSelectedServiceDetails();

                    if (details) {
                        openServiceModal(details);
                    }
                });
            }

            modalCloseButtons.forEach((button) => {
                button.addEventListener('click', closeServiceModal);
            });

            if (modalBackdrop) {
                modalBackdrop.addEventListener('click', closeServiceModal);
            }

            guestNoticeCloseButtons.forEach((button) => {
                button.addEventListener('click', closeGuestNoticeModal);
            });

            if (guestNoticeBackdrop) {
                guestNoticeBackdrop.addEventListener('click', closeGuestNoticeModal);
            }

            if (quantityInput) {
                if (isGuest) {
                    quantityInput.value = '';
                }
                quantityInput.addEventListener('input', function (event) {
                    if (isGuest) {
                        event.preventDefault();
                        showGuestNotice(event);
                        calculateTotalPrice();
                        return;
                    }

                    calculateTotalPrice();
                });

                if (isGuest) {
                    quantityInput.addEventListener('click', showGuestNotice);
                } else {
                    quantityInput.addEventListener('blur', calculateTotalPrice);
                }
            }

            quantityShortcuts.forEach(button => {
                if (isGuest) {
                    button.addEventListener('click', showGuestNotice);
                    return;
                }

                button.addEventListener('click', function (event) {
                    event.preventDefault();

                    if (!quantityInput) {
                        return;
                    }

                    const amount = this.getAttribute('data-amount');
                    const parsedAmount = Number.parseInt(amount || '', 10);

                    if (Number.isNaN(parsedAmount) || parsedAmount <= 0) {
                        return;
                    }

                    quantityInput.value = parsedAmount;
                    calculateTotalPrice();
                });
            });

            calculateTotalPrice();

            if (orderForm) {
                orderForm.addEventListener('submit', function (event) {
                    if (countdownTimeoutId !== null) {
                        event.preventDefault();
                        return;
                    }

                    event.preventDefault();

                    const originalLabel = submitButton ? (submitButton.dataset.originalLabel || submitButton.textContent.trim()) : '';

                    if (submitButton) {
                        submitButton.dataset.originalLabel = originalLabel;
                        submitButton.disabled = true;
                        submitButton.textContent = formatCountdownLabel(ORDER_SUBMIT_DELAY_SECONDS);
                    }

                    launchPrayerWave(urlInputField);

                    let remainingSeconds = ORDER_SUBMIT_DELAY_SECONDS;

                    countdownIntervalId = window.setInterval(() => {
                        remainingSeconds -= 1;

                        if (remainingSeconds > 0) {
                            if (submitButton) {
                                submitButton.textContent = formatCountdownLabel(remainingSeconds);
                            }
                            return;
                        }

                        window.clearInterval(countdownIntervalId);
                        countdownIntervalId = null;
                    }, 1000);

                    countdownTimeoutId = window.setTimeout(() => {
                        if (submitButton) {
                            submitButton.textContent = verifyingLabel;
                        }

                        handleRecaptchaAndSubmit(originalLabel);
                    }, ORDER_SUBMIT_DELAY_MS);
                }, { passive: false });
            }
        });
    </script>
    @endpush
</x-base-layout>
