<x-base-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Điều phối đơn hàng toàn hệ thống') }}
        </h2>
    </x-slot>
    @include('orders._light-theme')

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 overflow-hidden p-6">
                @if (session('success'))
                    <div class="mb-4 font-medium text-sm text-green-600">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-4 font-medium text-sm text-red-600">
                        {{ session('error') }}
                    </div>
                @endif
                @if (session('info'))
                    <div class="mb-4 font-medium text-sm text-blue-600">
                        {{ session('info') }}
                    </div>
                @endif

                <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                    <form method="GET" class="flex flex-wrap gap-3 p-4 mb-6">
                        <div>
                            <label for="filter_search" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Search') }}</label>
                            <input id="filter_search" type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="mt-1 w-40 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="{{ __('Order ID, URL, user...') }}">
                        </div>

                        <div>
                            <label for="filter_status" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Status') }}</label>
                            @php
                                $currentStatus = $filters['status'] ?? 'pending';
                            @endphp
                            <select id="filter_status" name="status" class="mt-1 w-40 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="all" @selected($currentStatus === 'all')>{{ __('All') }}</option>
                                <option value="pending" @selected($currentStatus === 'pending')>{{ __('Pending') }}</option>
                                <option value="processing" @selected($currentStatus === 'processing')>{{ __('Processing') }}</option>
                                <option value="completed" @selected($currentStatus === 'completed')>{{ __('Completed') }}</option>
                                <option value="cancelled" @selected($currentStatus === 'cancelled')">{{ __('Cancelled') }}</option>
                                <option value="failed" @selected($currentStatus === 'failed')">{{ __('Failed') }}</option>
                            </select>
                        </div>

                        <div>
                            <label for="filter_service" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Service') }}</label>
                            <select id="filter_service" name="service_id" class="mt-1 w-40 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">{{ __('All') }}</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}" @selected(($filters['service_id'] ?? '') == $service->id)>{{ $service->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="filter_date_from" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('From') }}</label>
                            <input id="filter_date_from" type="date" name="date_from" class="mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" value="{{ $filters['date_from'] ?? '' }}">
                        </div>

                        <div>
                            <label for="filter_date_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('To') }}</label>
                            <input id="filter_date_to" type="date" name="date_to" class="mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" value="{{ $filters['date_to'] ?? '' }}">
                        </div>

                        <div>
                            <label class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                            <button type="submit" class="inline-flex items-center justify-center px-5 py-3 mt-1 border border-[#1f1f1d] bg-[#1f1f1d] text-xs font-semibold uppercase tracking-widest text-white transition ease-in-out duration-150 hover:bg-[#2c2c2a] hover:border-[#2c2c2a] focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-[#0a0a0a] active:bg-[#1f1f1d] active:border-[#1f1f1d] focus:border-[#1f1f1d] disabled:opacity-50 rounded-none">
                                {{ __('Filter') }}
                            </button>
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                            <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center px-5 py-3 mt-1 border border-[#1f1f1d] bg-[#1f1f1d] text-xs font-semibold uppercase tracking-widest text-white transition ease-in-out duration-150 hover:bg-[#2c2c2a] hover:border-[#2c2c2a] focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-[#0a0a0a] active:bg-[#1f1f1d] active:border-[#1f1f1d] focus:border-[#1f1f1d] disabled:opacity-50 rounded-none">
                                {{ __('Reset') }}
                            </a>
                        </div>
                    </form>
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3">{{ __('ID') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('User') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Service') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Quantity') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Total Price') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Tags') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Status') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Created At') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr class="bg-white border-b">
                                    <td class="px-6 py-4 font-mono text-gray-900">#{{ $order->id }}</td>
                                    <td class="px-6 py-4 text-gray-900">
                                        {{ optional($order->user)->name ?? __('Guest') }}
                                        @if ($order->user)
                                            <span class="block text-xs text-gray-500">{{ $order->user->email }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-gray-900">
                                        {{ optional($order->boosterService)->name ?? __('N/A') }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-900">
                                        {{ number_format($order->quantity) }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-900">
                                        {{ number_format($order->total_price, 2) }}
                                    </td>
                                    <td class="px-6 py-4">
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
                                            $statusStyles = [
                                                'pending' => ['label' => __('Pending'), 'class' => 'text-white bg-amber-600'],
                                                'processing' => ['label' => __('Processing'), 'class' => 'text-white bg-blue-600'],
                                                'completed' => ['label' => __('Completed'), 'class' => 'text-white bg-emerald-600'],
                                                'cancelled' => ['label' => __('Cancelled'), 'class' => 'text-white bg-rose-600'],
                                                'failed' => ['label' => __('Failed'), 'class' => 'text-white bg-red-600'],
                                            ];
                                            $statusKey = $order->status;
                                            $statusDefinition = $statusStyles[$statusKey] ?? [
                                                'label' => __(ucfirst($statusKey ?? __('Unknown'))),
                                                'class' => 'text-white bg-gray-500',
                                            ];
                                        @endphp
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wide px-2 py-1 rounded-md {{ $statusDefinition['class'] }}">
                                            {{ $statusDefinition['label'] }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-900">
                                        <time datetime="{{ $order->created_at->toIso8601String() }}" data-localized-datetime>
                                            {{ $order->created_at->format('d/m/Y H:i') }}
                                        </time>
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        @if ($order->status === 'pending')
                                            <div class="flex items-center gap-3 justify-end">
                                                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="processing">
                                                    <button type="submit" class="font-medium text-green-600 hover:underline">
                                                        {{ __('Process') }}
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="cancelled">
                                                    <button type="submit" class="font-medium text-red-600 hover:underline">
                                                        {{ __('Cancel') }}
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-sm text-gray-500">{{ __('No actions available') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                                        {{ __('No orders found for the selected filters.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</x-base-layout>
