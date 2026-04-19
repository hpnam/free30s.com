<x-base-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Workspace') }}
        </h2>
    </x-slot>

    @include('orders._light-theme')
    @push('styles')
        <style>
            .workspace-category-button.workspace-category-active {
                border-color: #111111;
                background-color: #f3f4f6;
            }
        </style>
    @endpush

    @php
        $platformCount = $platforms->count();
        $categoryCount = $platforms->sum(fn ($platform) => $platform->serviceCategories->count());
        $serviceCount = $services->count();
    @endphp

    <div class="py-12 orders-surface">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="orders-card p-4 bg-white border border-gray-200">
                    <p class="text-xs uppercase tracking-[0.3em] text-gray-400">{{ __('Platforms') }}</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($platformCount) }}</p>
                    <p class="text-sm text-gray-500">{{ __('Visible to customers') }}</p>
                </div>
                <div class="orders-card p-4 bg-white border border-gray-200">
                    <p class="text-xs uppercase tracking-[0.3em] text-gray-400">{{ __('Categories') }}</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($categoryCount) }}</p>
                    <p class="text-sm text-gray-500">{{ __('Organized inside platforms') }}</p>
                </div>
                <div class="orders-card p-4 bg-white border border-gray-200">
                    <p class="text-xs uppercase tracking-[0.3em] text-gray-400">{{ __('Services') }}</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($serviceCount) }}</p>
                    <p class="text-sm text-gray-500">{{ __('Ready to order') }}</p>
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-12">
                <aside class="xl:col-span-4">
                    <div class="orders-card p-0 bg-white border border-gray-200 overflow-hidden xl:sticky xl:top-24">
                        <div class="px-6 pt-6 pb-4 border-b border-gray-100 space-y-4 bg-gray-50">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs uppercase tracking-[0.3em] text-gray-400">{{ __('Workspace Tree') }}</p>
                                    <h3 class="text-xl font-semibold text-gray-900">{{ __('Platforms & Categories') }}</h3>
                                </div>
                                <button
                                    type="button"
                                    class="text-xs font-semibold uppercase tracking-wide text-indigo-600"
                                    data-role="workspace-clear-category"
                                >
                                    {{ __('Clear') }}
                                </button>
                            </div>
                            <div class="relative">
                                <input
                                    type="text"
                                    class="orders-input pr-10"
                                    placeholder="{{ __('Search category or platform...') }}"
                                    data-role="workspace-search"
                                />
                                <span class="absolute inset-y-0 right-3 flex items-center text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m21 21-4.35-4.35m1.6-5.4A7 7 0 1 1 5.5 5.5a7 7 0 0 1 12.75 5.75Z" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <nav class="max-h-[70vh] overflow-y-auto" data-role="workspace-tree">
                            @forelse ($platforms as $platform)
                                <div class="border-b border-gray-100" data-role="workspace-platform">
                                    <button
                                        type="button"
                                        class="w-full flex items-center justify-between px-6 py-4 text-left font-semibold text-gray-900 hover:bg-gray-50"
                                        data-role="workspace-platform-toggle"
                                    >
                                        <div>
                                            <p>{{ $platform->name }}</p>
                                            <p class="text-xs text-gray-500">
                                                {{ trans_choice('{0} No categories|{1} :count category|[2,*] :count categories', $platform->serviceCategories->count(), ['count' => $platform->serviceCategories->count()]) }}
                                            </p>
                                        </div>
                                        <svg class="size-4 text-gray-400 transition-transform" data-role="workspace-platform-chevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 9l6 6 6-6" />
                                        </svg>
                                    </button>
                                    <div class="px-4 pb-4 space-y-2 hidden" data-role="workspace-category-list">
                                        @forelse ($platform->serviceCategories as $category)
                                            @php
                                                $serviceCodes = $category->boosterServices->pluck('code')->values();
                                                $serviceSummaries = $category->boosterServices->map(fn ($service) => [
                                                    'code' => $service->code,
                                                    'name' => $service->name,
                                                    'unit_price' => (string) $service->unit_price,
                                                ])->values();
                                            @endphp
                                            <button
                                                type="button"
                                                class="w-full text-left px-3 py-2 rounded-md border border-gray-200 hover:border-gray-900 hover:bg-gray-50 text-sm workspace-category-button"
                                                data-role="workspace-category"
                                                data-category-id="{{ $category->id }}"
                                                data-category-name="{{ $category->name }}"
                                                data-category-description="{{ $category->description }}"
                                                data-platform-name="{{ $platform->name }}"
                                                data-service-codes='@json($serviceCodes)'
                                                data-service-summary='@json($serviceSummaries)'
                                            >
                                                <span class="font-semibold text-gray-900">{{ $category->name }}</span>
                                                <span class="block text-xs text-gray-500 mt-0.5">
                                                    {{ trans_choice('{0} No services|{1} :count service|[2,*] :count services', $serviceCodes->count(), ['count' => $serviceCodes->count()]) }}
                                                </span>
                                            </button>
                                        @empty
                                            <p class="text-xs text-gray-500 italic px-3 py-2 bg-gray-50 rounded-md">{{ __('No categories found for this platform.') }}</p>
                                        @endforelse
                                    </div>
                                </div>
                            @empty
                                <p class="p-6 text-sm text-gray-500">{{ __('No platforms available yet. Please create one in the admin area.') }}</p>
                            @endforelse
                        </nav>
                    </div>
                </aside>

                <section class="xl:col-span-4 space-y-6">
                    <div class="orders-card p-6 bg-white border border-gray-200 space-y-5">
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs uppercase tracking-[0.4em] text-gray-400">{{ __('Platform') }}</p>
                                <p class="text-xl font-semibold text-gray-900" data-role="workspace-selected-platform">{{ __('All Platforms') }}</p>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-[0.4em] text-gray-400">{{ __('Category') }}</p>
                                <p class="text-xl font-semibold text-gray-900" data-role="workspace-selected-category">{{ __('All Categories') }}</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600" data-role="workspace-selected-description">
                            {{ __('Select a category to focus the catalog and the order form on a single workflow.') }}
                        </p>
                    </div>

                    <div class="orders-card p-6 bg-white border border-gray-200" data-role="workspace-service-preview-wrapper" hidden>
                        <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
                            <div>
                                <p class="text-xs uppercase tracking-[0.3em] text-gray-400">{{ __('Services Preview') }}</p>
                                <p class="text-sm text-gray-500">{{ __('These services become the shortlist inside the form.') }}</p>
                            </div>
                            <button type="button" class="text-xs text-indigo-600" data-role="workspace-clear-category">{{ __('Reset') }}</button>
                        </div>
                        <ul class="space-y-2 text-sm text-gray-800" data-role="workspace-service-preview"></ul>
                    </div>
                </section>

                <section class="xl:col-span-4">
                    <div class="orders-card p-6 bg-white border border-gray-200 space-y-6 xl:sticky xl:top-24">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                            <div>
                                <p class="text-xs uppercase tracking-[0.3em] text-gray-400">{{ __('Order Form') }}</p>
                                <h3 class="text-xl font-semibold text-gray-900">{{ __('Create Booster Order') }}</h3>
                            </div>
                            <span class="text-xs text-gray-500">{{ __('Filtered by selected category (optional)') }}</span>
                        </div>
                        <form method="POST" action="{{ route('orders.store') }}" class="space-y-6">
                            @include('orders._form', ['services' => $services, 'redirectTarget' => 'workspace'])
                            <div class="flex items-center justify-end">
                                <button type="submit" class="orders-primary-button rounded-md focus:outline-none focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                                    {{ __('Place Order') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </div>

    @include('orders._service-detail-modal')
    @include('orders._form-scripts')

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const categoryButtons = document.querySelectorAll('[data-role="workspace-category"]');
                const platformWrapper = document.querySelectorAll('[data-role="workspace-platform-toggle"]');
                const selectedPlatformLabel = document.querySelector('[data-role="workspace-selected-platform"]');
                const selectedCategoryLabel = document.querySelector('[data-role="workspace-selected-category"]');
                const selectedDescription = document.querySelector('[data-role="workspace-selected-description"]');
                const clearButton = document.querySelector('[data-role="workspace-clear-category"]');
                const searchInput = document.querySelector('[data-role="workspace-search"]');
                const previewWrapper = document.querySelector('[data-role="workspace-service-preview-wrapper"]');
                const previewList = document.querySelector('[data-role="workspace-service-preview"]');
                let activeCategoryButton = null;

                const defaultDescription = selectedDescription?.textContent || '';

                function togglePlatform(button) {
                    const list = button.closest('[data-role="workspace-platform"]').querySelector('[data-role="workspace-category-list"]');
                    const chevron = button.querySelector('[data-role="workspace-platform-chevron"]');
                    const isHidden = list.classList.contains('hidden');
                    list.classList.toggle('hidden', !isHidden);
                    chevron.classList.toggle('rotate-180', isHidden);
                }

                platformWrapper.forEach(btn => btn.addEventListener('click', () => togglePlatform(btn)));

                function applySearchFilter(term) {
                    const normalized = term.trim().toLowerCase();
                    document.querySelectorAll('[data-role="workspace-platform"]').forEach((platformNode) => {
                        const platformName = platformNode.querySelector('[data-role="workspace-platform-toggle"] p').textContent.toLowerCase();
                        let platformMatches = platformName.includes(normalized);
                        let visibleCategory = false;

                        platformNode.querySelectorAll('[data-role="workspace-category"]').forEach((categoryButton) => {
                            const name = categoryButton.dataset.categoryName?.toLowerCase() || '';
                            const matches = normalized.length === 0 || name.includes(normalized) || platformMatches;
                            categoryButton.classList.toggle('hidden', !matches);
                            visibleCategory = visibleCategory || matches;
                        });

                        platformNode.classList.toggle('hidden', normalized.length > 0 && !platformMatches && !visibleCategory);
                    });
                }

                searchInput?.addEventListener('input', (event) => applySearchFilter(event.target.value));

                function renderServicePreview(services) {
                    if (!previewWrapper || !previewList) {
                        return;
                    }

                    previewList.innerHTML = '';
                    services.forEach((service) => {
                        const li = document.createElement('li');
                        li.className = 'flex items-center justify-between border border-gray-100 rounded-md px-3 py-2';
                        li.innerHTML = `
                            <span class="font-semibold text-gray-900">${service.name}</span>
                            <span class="text-xs text-gray-500">${service.code} · ${parseFloat(service.unit_price).toFixed(2)} {{ __('currency.xu') }}</span>
                        `;
                        previewList.appendChild(li);
                    });

                    previewWrapper.hidden = services.length === 0;
                }

                function updateSelection(button) {
                    if (activeCategoryButton) {
                        activeCategoryButton.classList.remove('workspace-category-active');
                    }

                    if (!button) {
                        activeCategoryButton = null;
                        if (selectedPlatformLabel) {
                            selectedPlatformLabel.textContent = @json(__('All Platforms'));
                        }
                        if (selectedCategoryLabel) {
                            selectedCategoryLabel.textContent = @json(__('All Categories'));
                        }
                        if (selectedDescription) {
                            selectedDescription.textContent = defaultDescription;
                        }
                        renderServicePreview([]);
                        window.free30sOrderForm?.clearServiceFilters?.();
                        return;
                    }

                    activeCategoryButton = button;
                    button.classList.add('workspace-category-active');

                    const platformName = button.dataset.platformName || @json(__('Unknown Platform'));
                    const categoryName = button.dataset.categoryName || @json(__('Selected Category'));
                    const categoryDescription = button.dataset.categoryDescription?.trim() || @json(__('No description available.'));
                    let serviceCodes = [];
                    let serviceSummary = [];
                    try {
                        serviceCodes = JSON.parse(button.dataset.serviceCodes || '[]');
                    } catch (error) {
                        serviceCodes = [];
                    }
                    try {
                        serviceSummary = JSON.parse(button.dataset.serviceSummary || '[]');
                    } catch (error) {
                        serviceSummary = [];
                    }

                    if (selectedPlatformLabel) {
                        selectedPlatformLabel.textContent = platformName;
                    }

                    if (selectedCategoryLabel) {
                        selectedCategoryLabel.textContent = categoryName;
                    }

                    if (selectedDescription) {
                        selectedDescription.textContent = categoryDescription;
                    }

                    renderServicePreview(serviceSummary);

                    if (Array.isArray(serviceCodes) && serviceCodes.length > 0) {
                        window.free30sOrderForm?.filterServicesByCodes?.(serviceCodes);
                    } else {
                        window.free30sOrderForm?.clearServiceFilters?.();
                    }
                }

                categoryButtons.forEach((button) => {
                    button.addEventListener('click', () => updateSelection(button));
                });

                if (clearButton) {
                    clearButton.addEventListener('click', () => updateSelection(null));
                }
            });
        </script>
    @endpush
</x-base-layout>
