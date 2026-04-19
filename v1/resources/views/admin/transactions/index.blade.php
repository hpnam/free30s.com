<x-base-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Giám sát giao dịch ví') }}
        </h2>
    </x-slot>
    @include('orders._light-theme')

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 overflow-hidden p-6">

                @if (session('success'))
                    <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-4 font-medium text-sm text-red-600 dark:text-red-400">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                    <form method="GET" class="flex flex-wrap gap-3 p-4 mb-6">
                        <div>
                            <label for="filter_search" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Search') }}</label>
                            <input id="filter_search" type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="mt-1 w-40 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-gray-900 dark:border-gray-700 dark:text-gray-100" placeholder="{{ __('User name or email') }}">
                        </div>

                        <div>
                            <label for="filter_status" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Status') }}</label>
                            @php
                                $currentStatus = $filters['status'] ?? 'pending';
                            @endphp
                            <select id="filter_status" name="status" class="mt-1 w-40 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-gray-900 dark:border-gray-700 dark:text-gray-100">
                                <option value="all" @selected($currentStatus === 'all')>{{ __('All') }}</option>
                                <option value="pending" @selected($currentStatus === 'pending')>{{ __('Pending') }}</option>
                                <option value="completed" @selected($currentStatus === 'completed')>{{ __('Completed') }}</option>
                            </select>
                        </div>

                        <div>
                            <label for="filter_date_from" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('From') }}</label>
                            <input id="filter_date_from" type="date" name="date_from" class="mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-gray-900 dark:border-gray-700 dark:text-gray-100" value="{{ $filters['date_from'] ?? '' }}">
                        </div>

                        <div>
                            <label for="filter_date_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('To') }}</label>
                            <input id="filter_date_to" type="date" name="date_to" class="mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-gray-900 dark:border-gray-700 dark:text-gray-100" value="{{ $filters['date_to'] ?? '' }}">
                        </div>

                        <div>
                            <label for="filter_date_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                            <button type="submit" class="inline-flex items-center justify-center px-5 py-3 mt-1 border border-[#1f1f1d] bg-[#1f1f1d] text-xs font-semibold uppercase tracking-widest text-white transition ease-in-out duration-150 hover:bg-[#2c2c2a] hover:border-[#2c2c2a] focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-[#0a0a0a] active:bg-[#1f1f1d] active:border-[#1f1f1d] focus:border-[#1f1f1d] disabled:opacity-50 rounded-none">
                                {{ __('Filter') }}
                            </button>
                        </div>
                        <div>
                            <label for="filter_date_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                            <a href="{{ route('admin.transactions.index') }}" class="inline-flex items-center justify-center px-5 py-3 mt-1 border border-[#1f1f1d] bg-[#1f1f1d] text-xs font-semibold uppercase tracking-widest text-white transition ease-in-out duration-150 hover:bg-[#2c2c2a] hover:border-[#2c2c2a] focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-[#0a0a0a] active:bg-[#1f1f1d] active:border-[#1f1f1d] focus:border-[#1f1f1d] disabled:opacity-50 rounded-none">
                                {{ __('Reset') }}
                            </a>
                        </div>
                    </form>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('ID') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('User') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Type') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Amount') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Details') }}</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($transactions as $transaction)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $transaction->id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $transaction->payable->name }} ({{ __('ID') }}: {{ $transaction->payable->id }})</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $typeStyles = [
                                                'deposit' => ['label' => __('Deposit'), 'class' => 'text-white bg-emerald-600 dark:bg-emerald-600'],
                                                'withdraw' => ['label' => __('Withdraw'), 'class' => 'text-white bg-amber-600 dark:bg-amber-600'],
                                                'transfer' => ['label' => __('Transfer'), 'class' => 'text-white bg-sky-600 dark:bg-sky-600'],
                                                'payment' => ['label' => __('Payment'), 'class' => 'text-white bg-indigo-600 dark:bg-indigo-600'],
                                            ];
                                            $typeKey = $transaction->type;
                                            $typeDefinition = $typeStyles[$typeKey] ?? [
                                                'label' => __(ucfirst($typeKey ?? __('Unknown'))),
                                                'class' => 'text-white bg-gray-500 dark:bg-gray-300',
                                            ];
                                        @endphp
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wide px-2 py-1 rounded-md {{ $typeDefinition['class'] }}">
                                            {{ __($transaction->type) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($transaction->type === 'withdraw' ? abs($transaction->amountFloat) : $transaction->amountFloat, 2) }} {{ $transaction->wallet->currency }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <time datetime="{{ $transaction->created_at->toIso8601String() }}" data-localized-datetime>
                                            {{ $transaction->created_at->format('d/m/Y H:i') }}
                                        </time>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        @if($transaction->meta)
                                            @foreach($transaction->meta as $key => $value)
                                                <div><strong>{{ $key }}:</strong> {{ $value }}</div>
                                            @endforeach
                                        @else
                                            <span class="text-gray-500">{{ __('No details available') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap text-sm text-gray-900">
                                        @if (! $transaction->confirmed)
                                            <form action="{{ route('admin.transactions.confirm', $transaction) }}" method="POST" class="inline-block">
                                                @csrf
                                                <button type="submit" class="font-medium text-green-600 dark:text-green-500 hover:underline">{{ __('Confirm') }}</button>
                                            </form>
                                            <form action="{{ route('admin.transactions.reject', $transaction) }}" method="POST" class="inline-block ml-4">
                                                @csrf
                                                <button type="submit" class="font-medium text-red-600 dark:text-red-500 hover:underline">{{ __('Reject') }}</button>
                                            </form>
                                        @else
                                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ __('No actions available') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center">{{ __('No pending transactions found.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-base-layout>
