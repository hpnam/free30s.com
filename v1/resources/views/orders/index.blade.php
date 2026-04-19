<x-base-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-gray-900 leading-tight">
            {{ __('Tạo & quản trị đơn hàng') }}
        </h2>
    </x-slot>

    @include('orders._light-theme')

    <div class="py-12 orders-surface">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="orders-surface overflow-hidden mb-6">
                <div class="p-6 lg:p-8 orders-card">
                    @if (session('success'))
                        <div class="mb-4 p-4 text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 p-4 text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 p-4 text-red-700">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('orders.store') }}" class="space-y-6">
                        @csrf

                        @include('orders._form')

                        <div class="flex items-center justify-end">
                            <button type="submit" class="orders-primary-button rounded-md focus:outline-none focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                                {{ __('Place Order') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="orders-surface overflow-hidden">
                <div class="p-6 lg:p-8 orders-card space-y-6">
                    <h3 class="text-2xl font-semibold mb-6">{{ __('Your Orders') }}</h3>

                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('orders.index') }}" class="flex flex-wrap gap-3 items-center">
                        <!-- Filter by Service -->
                        <div>
                            <label for="filter_service_code" class="block text-xs uppercase tracking-wide orders-muted-label">{{ __('Service') }}</label>
                            <select name="service_code" id="filter_service_code" class="orders-input mt-1">
                                <option value="">-- {{ __('All Services') }} --</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->code }}" @selected(request('service_code') == $service->code)>{{ $service->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filter by Status -->
                        <div>
                            <label for="filter_status" class="block text-xs uppercase tracking-wide orders-muted-label">{{ __('Status') }}</label>
                            <select name="status" id="filter_status" class="orders-input mt-1">
                                <option value="">-- {{ __('All Statuses') }} --</option>
                                <option value="pending" @selected(request('status') == 'pending')>{{ __('Pending') }}</option>
                                <option value="processing" @selected(request('status') == 'processing')>{{ __('Processing') }}</option>
                                <option value="completed" @selected(request('status') == 'completed')>{{ __('Completed') }}</option>
                                <option value="cancelled" @selected(request('status') == 'cancelled')>{{ __('Cancelled') }}</option>
                                <option value="failed" @selected(request('status') == 'failed')>{{ __('Failed') }}</option>
                            </select>
                        </div>

                        <!-- Action Buttons -->
                        
                        <div>
                            <label for="filter_date_to" class="block text-xs uppercase tracking-wide orders-muted-label">&nbsp;</label>
                            <button type="submit" class="orders-primary-button mt-1">
                                {{ __('Filter') }}
                            </button>
                        </div>
                        <div>
                            <label for="filter_date_to" class="block text-xs uppercase tracking-wide orders-muted-label">&nbsp;</label>
                            <a href="{{ route('orders.index') }}" class="orders-primary-button mt-1">
                                {{ __('Reset') }}
                            </a>
                        </div>
                    </form>

                    <!-- Orders Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Code') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Service') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Quantity') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('URL') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Total') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Tags') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($orders as $order)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-mono">{{ ('#' . $order->id) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ optional($order->boosterService)->name ?? __('N/A') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($order->quantity) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 truncate" style="max-width: 200px;">
                                            <a href="{{ $order->url }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">{{ $order->url }}</a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($order->total_price, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            @php
                                                $tags = array_values(array_filter((array) data_get($order->meta_data, 'tags', []), fn ($tag) => filled($tag)));
                                                $maxTagPills = 3;
                                                $visibleTags = array_slice($tags, 0, $maxTagPills);
                                                $remainingTags = max(count($tags) - $maxTagPills, 0);
                                            @endphp
                                            @if ($visibleTags !== [])
                                                <div class="flex flex-wrap items-center gap-1.5">
                                                    @foreach ($visibleTags as $tag)
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 text-xs font-medium">
                                                            {{ \Illuminate\Support\Str::limit($tag, 24) }}
                                                        </span>
                                                    @endforeach
                                                    @if ($remainingTags > 0)
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-gray-200 text-gray-600 text-xs font-semibold">
                                                            +{{ $remainingTags }}
                                                        </span>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-xs text-gray-400 uppercase tracking-wide">—</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $statusLabels = [
                                                    'pending' => __('Pending'),
                                                    'processing' => __('Processing'),
                                                    'completed' => __('Completed'),
                                                    'cancelled' => __('Cancelled'),
                                                    'failed' => __('Failed'),
                                                ];
                                                $statusKey = $order->status ?? 'unknown';
                                                $statusLabel = $statusLabels[$statusKey] ?? __('Unknown');
                                            @endphp
                                            <span class="orders-status-pill" data-status="{{ $statusKey }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <time datetime="{{ $order->created_at->toIso8601String() }}" data-localized-datetime>
                                                {{ $order->created_at->format('d/m/Y H:i') }}
                                            </time>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                                            {{ __('No orders found.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('orders._service-detail-modal')

    @include('orders._form-scripts')
</x-base-layout>
