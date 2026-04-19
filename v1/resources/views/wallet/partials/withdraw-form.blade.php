<form method="POST" action="{{ route('wallet.withdraw.store') }}" class="space-y-6">
    @csrf

    <div>
        <label for="withdraw_amount" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Amount') }}</label>
        <div class="mt-1">
            <input id="withdraw_amount" name="amount" type="number" min="0" step="0.01" required value="{{ old('amount') }}" class="w-full">
        </div>
        <p class="mt-2 text-xs text-[#A1A09A]">{{ __('Available balance: :amount', ['amount' => $availableBalanceFormatted ?? '0']) }}</p>
        @error('amount')
            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="withdraw_destination" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Destination') }}</label>
        <div class="mt-1">
            <select id="withdraw_destination" name="destination" required class="w-full">
                <option value="">{{ __('Select destination') }}</option>
                @foreach (($withdrawDestinations ?? []) as $value => $label)
                    <option value="{{ $value }}" @selected(old('destination') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        @error('destination')
            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="withdraw_reference" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Reference / Account Info') }}</label>
        <div class="mt-1">
            <textarea id="withdraw_reference" name="reference" rows="4" class="w-full">{{ old('reference') }}</textarea>
        </div>
        <p class="mt-2 text-xs text-[#A1A09A]">{{ __('Provide bank account, wallet address or other payout details.') }}</p>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('wallet.dashboard') }}" class="inline-flex items-center px-4 py-2 border border-[#3E3E3A] text-xs uppercase tracking-widest text-[#EDEDEC] hover:text-[#FF4433] transition">
            {{ __('Cancel') }}
        </a>
        <button type="submit" class="inline-flex items-center px-5 py-2 bg-[#1b1b18] border border-[#1b1b18] text-white text-sm uppercase tracking-widest hover:bg-black hover:border-black transition">
            {{ __('Request Withdrawal') }}
        </button>
    </div>
</form>
