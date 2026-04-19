<x-base-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Nạp tiền vào ví Free30s') }}
        </h2>
    </x-slot>
    @include('orders._light-theme')

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-[#2f2f2c]">
                <div class="px-6 py-4 border-b border-[#2f2f2c]">
                    <h3 class="text-lg font-semibold text-[#EDEDEC]">{{ __('Add money to your wallet') }}</h3>
                    <p class="text-sm text-[#A1A09A] mt-1">{{ __('Choose an amount and payment method to top up your balance.') }}</p>
                </div>

                <div class="px-6 py-6">
                    @include('wallet.partials.deposit-form')
                </div>
            </div>
        </div>
    </div>
</x-base-layout>
