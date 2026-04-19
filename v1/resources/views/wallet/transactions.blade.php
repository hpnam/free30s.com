<x-base-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Theo dõi giao dịch ví') }}
        </h2>
    </x-slot>
    @include('orders._light-theme')

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-[#2f2f2c]">
                <div class="p-6 border-b border-[#2f2f2c]">
                    <h3 class="text-lg font-semibold text-[#EDEDEC]">{{ __('All Transactions') }}</h3>
                    <p class="text-sm text-[#A1A09A]">{{ __('Review every credit and debit hitting your wallet.') }}</p>
                </div>

                <div class="p-6">
                    @include('wallet.partials.transactions-panel')
                </div>
            </div>
        </div>
    </div>
</x-base-layout>
