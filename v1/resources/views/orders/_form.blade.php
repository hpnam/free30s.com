@csrf
@php
    $redirectTarget = $redirectTarget ?? 'orders-index';
@endphp
<input type="hidden" name="redirect_to" value="{{ $redirectTarget }}">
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
        <x-input id="quantity" class="orders-input mt-1" type="number" name="quantity" :value="old('quantity', 100)" required min="1" />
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
            <span class=" text-gray-900">
                <span id="total_price_text">0.00</span> {{ __('currency.xu') }}
            </span>
        </div>
    </div>
</div>

<div class="border-t orders-divider my-4"></div>
