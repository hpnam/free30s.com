<x-base-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Toàn cảnh ví Free30s') }}
        </h2>
    </x-slot>
    @include('orders._light-theme')

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="md:grid md:grid-cols-3 md:gap-6 xl:grid-cols-3">
                <div class="md:col-span-1 p-5 bg-white overflow-hidden p-6 lg:p-8 border border-gray-200">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs uppercase tracking-[0.2em] text-[#A1A09A]">{{ __('Available Balance') }}</p>
                            <p class="mt-2 text-3xl font-semibold text-[#EDEDEC]">
                                {{ $availableBalanceFormatted ?? __('0.00') }}
                            </p>
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-[#A1A09A]">
                        {{ __('Last updated: :datetime', ['datetime' => $balanceRefreshedAt ?? __('N/A')]) }}
                    </p>
                </div>

                <div class="md:col-span-1 p-5 bg-white overflow-hidden p-6 lg:p-8 border border-gray-200">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs uppercase tracking-[0.2em] text-[#A1A09A]">{{ __('Pending Transactions') }}</p>
                            <p class="mt-2 text-3xl font-semibold text-[#F5F4F2]">
                                {{ $pendingTotalFormatted ?? __('0.00') }}
                            </p>
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-[#A1A09A]">
                        {{ __('Awaiting confirmation or settlement.') }}
                    </p>
                </div>

                <div class="md:col-span-1 p-5 bg-white overflow-hidden p-6 lg:p-8 border border-gray-200">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs uppercase tracking-[0.2em] text-[#A1A09A]">{{ __('Lifetime Earnings') }}</p>
                            <p class="mt-2 text-3xl font-semibold text-[#F5F4F2]">
                                {{ $lifetimeEarningsFormatted ?? __('0.00') }}
                            </p>
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-[#A1A09A]">
                        {{ __('Total credited to this wallet.') }}
                    </p>
                </div>
            </div>

            @php
                $walletTabs = [
                    'transactions' => __('Transactions'),
                    'deposit' => __('Deposit'),
                ];
                $initialWalletTab = array_key_first($walletTabs);
                @endphp
            @php
                $prefersDeposit = old('amount') || old('method') || ($errors->any() ?? false);
                $computedInitialTab = $prefersDeposit ? 'deposit' : $initialWalletTab;
            @endphp
            <div class="bg-white overflow-hidden">
                <div
                    class="p-6 lg:p-8 bg-white border border-gray-200"
                    x-data="{
                        tab: '{{ $computedInitialTab }}',
                        tabMenuOpen: false,
                        tabs: @js($walletTabs),
                        init() {
                            const resolveHash = (hash) => hash ? hash.replace('#', '') : '';
                            const updateTabFromHash = () => {
                                const hashTab = resolveHash(window.location.hash);
                                if (hashTab && this.tabs[hashTab]) {
                                    this.tab = hashTab;
                                }
                            };
                            updateTabFromHash();
                            window.addEventListener('hashchange', updateTabFromHash);
                            this.$watch('tab', (value) => {
                                if (!this.tabs[value]) {
                                    return;
                                }
                                const base = window.location.pathname + window.location.search;
                                history.replaceState(null, '', `${base}#${value}`);
                            });
                        }
                    }"
                >
                    <div class="sm:hidden">
                        <div
                            class="relative rounded-md border border-[#2f2f2c] bg-[#141413] shadow-sm"
                            @click.outside="tabMenuOpen = false"
                        >
                            <button
                                type="button"
                                class="w-full flex items-center justify-between gap-2 px-4 py-2 text-sm font-medium uppercase tracking-wide text-[#F5F4F2] transition hover:text-[#FF6655] focus:outline-none"
                                @click="tabMenuOpen = !tabMenuOpen"
                                aria-haspopup="listbox"
                                :aria-expanded="tabMenuOpen"
                            >
                                <span x-text="tabs[tab]"></span>
                                <svg
                                    class="size-4 text-[#EDEDEC] transition-transform"
                                    :class="tabMenuOpen ? 'rotate-180' : ''"
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.5"
                                    stroke="currentColor"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>

                            <div
                                x-cloak
                                x-show="tabMenuOpen"
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute inset-x-0 z-20 mt-1 w-full rounded-md border border-[#2f2f2c] bg-[#1b1b1a] shadow-xl"
                                role="listbox"
                            >
                                @foreach ($walletTabs as $key => $label)
                                    <button
                                        type="button"
                                        @click="tab = '{{ $key }}'; tabMenuOpen = false"
                                        class="w-full flex items-center justify-between px-4 py-2 text-sm uppercase tracking-wide text-left transition first:rounded-t-md last:rounded-b-md"
                                        :class="tab === '{{ $key }}' ? 'text-[#EDEDEC] bg-[#1f1f1d]' : 'text-[#EDEDEC]/80 hover:text-[#EDEDEC] hover:bg-[#1f1f1d]'"
                                        role="option"
                                        :aria-selected="tab === '{{ $key }}'"
                                    >
                                        <span>{{ $label }}</span>
                                        <svg
                                            x-show="tab === '{{ $key }}'"
                                            class="size-4"
                                            xmlns="http://www.w3.org/2000/svg"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke-width="1.5"
                                            stroke="currentColor"
                                        >
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="pb-3">
                        @foreach ($walletTabs as $key => $label)
                            <button
                                type="button"
                                @click="tab = '{{ $key }}'"
                                class="px-4 py-2 text-sm font-medium uppercase tracking-wide transition"
                                :class="tab === '{{ $key }}' ? 'text-[#EDEDEC] border-b-2 border-[#EDEDEC]' : 'text-[#EDEDEC]/70 hover:text-[#EDEDEC]'"
                            >
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-6 space-y-6">
                        <div x-show="tab === 'transactions'" x-cloak class="bg-[#161615] border border-[#2f2f2c] p-6">
                            @include('wallet.partials.transactions-panel')
                        </div>

                        <div x-show="tab === 'deposit'" x-cloak class="bg-[#161615] border border-[#2f2f2c] p-6">
                            @include('wallet.partials.deposit-form')
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-base-layout>
