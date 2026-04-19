<div class="space-y-6">
    <form method="GET" class="flex flex-wrap gap-3 items-center">
        <div>
            <label for="filter_type" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Type') }}</label>
            <select id="filter_type" name="type" class="mt-1 w-40">
                <option value="">{{ __('All') }}</option>
                <option value="deposit" @selected(request('type') === 'deposit')>{{ __('Deposit') }}</option>
                <option value="withdraw" @selected(request('type') === 'withdraw')>{{ __('Withdraw') }}</option>
                <option value="transfer" @selected(request('type') === 'transfer')>{{ __('Transfer') }}</option>
                <option value="payment" @selected(request('type') === 'payment')>{{ __('Payment') }}</option>
            </select>
        </div>
        <div>
            <label for="filter_status" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Status') }}</label>
            <select id="filter_status" name="status" class="mt-1 w-40">
                <option value="">{{ __('All') }}</option>
                <option value="pending" @selected(request('status') === 'pending')>{{ __('Pending') }}</option>
                <option value="completed" @selected(request('status') === 'completed')>{{ __('Completed') }}</option>
                <option value="failed" @selected(request('status') === 'failed')>{{ __('Failed') }}</option>
            </select>
        </div>
        <div>
            <label for="filter_date_from" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('From') }}</label>
            <input id="filter_date_from" type="date" name="date_from" class="mt-1" value="{{ request('date_from') }}">
        </div>
        <div>
            <label for="filter_date_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('To') }}</label>
            <input id="filter_date_to" type="date" name="date_to" class="mt-1" value="{{ request('date_to') }}">
        </div>
        <div>
            <label for="filter_date_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
            <button type="submit" class="inline-flex items-center justify-center px-5 py-3 mt-1 border border-[#1f1f1d] bg-[#1f1f1d] text-xs font-semibold uppercase tracking-widest text-white transition ease-in-out duration-150 hover:bg-[#2c2c2a] hover:border-[#2c2c2a] focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-[#0a0a0a] active:bg-[#1f1f1d] active:border-[#1f1f1d] focus:border-[#1f1f1d] disabled:opacity-50 rounded-none">
                {{ __('Filter') }}
            </button>
        </div>
        <div>
            <label for="wallet_filter_reset" class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
            <a id="wallet_filter_reset" href="{{ url()->current() }}" class="inline-flex items-center justify-center px-5 py-3 mt-1 border border-[#1f1f1d] bg-[#1f1f1d] text-xs font-semibold uppercase tracking-widest text-white transition ease-in-out duration-150 hover:bg-[#2c2c2a] hover:border-[#2c2c2a] focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-[#0a0a0a] active:bg-[#1f1f1d] active:border-[#1f1f1d] focus:border-[#1f1f1d] disabled:opacity-50 rounded-none">
                {{ __('Reset') }}
            </a>
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-[#2f2f2c] text-sm">
            <thead class="bg-[#111110] text-[#A1A09A] uppercase tracking-wide text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('ID') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Date') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Type') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('Amount') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Balance') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Status') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Approval Status') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Note') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#2f2f2c]">
                @forelse ($transactions as $transaction)
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap font-mono">
                            <div class="flex items-center gap-2" x-data="{
                                textToCopy: '{{ $transaction->uuid }}',
                                copied: false,
                                copyToClipboard() {
                                    navigator.clipboard.writeText(this.textToCopy).then(() => {
                                        this.copied = true;
                                        setTimeout(() => { this.copied = false }, 2000);
                                    });
                                }
                            }">
                                <span>{{ \Illuminate\Support\Str::limit($transaction->uuid, 9, '...') }}</span>
                                <button @click="copyToClipboard()" class="text-[#A1A09A] hover:text-white" :title="copied ? '{{ __('Copied!') }}' : '{{ __('Copy ID') }}'">
                                    <x-heroicon-o-clipboard-document x-show="!copied" class="size-4" />
                                    <x-heroicon-o-clipboard-document-check x-show="copied" x-cloak class="size-4 text-green-400" />
                                </button>
                            </div>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <time datetime="{{ $transaction->created_at->toIso8601String() }}" data-localized-datetime>
                                {{ $transaction->created_at->format('d/m/Y H:i') }}
                            </time>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap uppercase">
                            @php
                                $typeLabels = [
                                    'deposit' => __('Deposit'),
                                    'withdraw' => __('Withdraw'),
                                ];
                                $typeLabel = $typeLabels[$transaction->type] ?? strtoupper($transaction->type);
                            @endphp
                            {{ $typeLabel }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-right font-semibold {{ $transaction->type === 'deposit' ? 'text-green-400' : 'text-red-500' }}">
                            {{ $transaction->type === 'deposit' ? '+' : '-' }} {{ number_format($transaction->type === 'withdraw' ? abs($transaction->amountFloat) : $transaction->amountFloat, 2) }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ number_format($transaction->wallet->balanceFloat, 2) }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @if ($transaction->confirmed)
                                <span class="inline-flex items-center px-2 py-1 text-xs uppercase tracking-wide text-green-400">
                                    {{ __('Completed') }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-1 text-xs uppercase tracking-wide text-yellow-500">
                                    {{ __('Pending') }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap uppercase">
                            {{ data_get($transaction, 'meta.status', 'N/A') }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap truncate" style="max-width: 200px;">
                            <span title="{{ $transaction->meta['notes'] ?? '' }}">
                                {{ $transaction->meta['notes'] ?? '—' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-[#A1A09A]">
                            {{ __('No transactions found for the selected filters.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($transactions instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator && $transactions->hasPages())
        <div class="mt-4">
            {{ $transactions->links() }}
        </div>
    @endif
</div>
