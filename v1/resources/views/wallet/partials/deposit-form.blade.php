@php
    $momoQrUrl = asset('images/payment-momo-qr.png');
    $bankQrUrl = asset('images/payment-bank-qr.png');
    $currentUserId = auth()->id() ?: 'USER_ID';
    $bankAccountHolder = 'ĐINH TRUNG TOÁN';
    $bankAccountNumber = '070077298965';
    $bankName = 'Sacombank';
    $bankTransferIntro = __('deposit.instructions.bank_transfer_intro');
    $momoIntro = __('deposit.instructions.momo_intro');
    $finalizeNote = __('deposit.instructions.finalize_note');
    $transferNoteLabel = __('deposit.transfer_note_label');
    $bankNameLabel = __('deposit.bank_name');
    $accountHolderLabel = __('deposit.account_holder');
    $accountNumberLabel = __('deposit.account_number');
    $phoneNumberLabel = __('deposit.phone_number');
    $copyIdTitle = __('Copy ID');
    $copiedTitle = __('Copied!');
    $depositInstructions = [
        'bank_transfer' => <<<HTML
            <div class="space-y-2 text-sm leading-relaxed">
                <p>{$bankTransferIntro}</p>
                <div>{$transferNoteLabel}
                    <strong><span class="border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white">S{$currentUserId}</span></strong>
                    <span x-data="{ textToCopy: 'S{$currentUserId}', copied: false, copyToClipboard() { navigator.clipboard.writeText(this.textToCopy).then(() => { this.copied = true; setTimeout(() => { this.copied = false }, 2000); }); } }">
                        <button @click="copyToClipboard()" class="text-[#A1A09A] hover:text-white" :title="copied ? '{$copiedTitle}' : '{$copyIdTitle}'" title="{$copyIdTitle}">
                            <svg x-show="!copied" class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 7.5V6.108c0-1.135.845-2.098 1.976-2.192.373-.03.748-.057 1.123-.08M15.75 18H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08M15.75 18.75v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5A3.375 3.375 0 0 0 6.375 7.5H5.25m11.9-3.664A2.251 2.251 0 0 0 15 2.25h-1.5a2.251 2.251 0 0 0-2.15 1.586m5.8 0c.065.21.1.433.1.664v.75h-6V4.5c0-.231.035-.454.1-.664M6.75 7.5H4.875c-.621 0-1.125.504-1.125 1.125v12c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V16.5a9 9 0 0 0-9-9Z" />
                            </svg>
                            <svg x-show="copied" class="size-4 text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75" />
                            </svg>
                        </button>
                    </span>
                </div>
                <div class="flex">
                    <img src="{$bankQrUrl}" alt="Bank Transfer QR" class="w-40 h-auto rounded-md shadow-md" />
                </div>
                <div>{$bankNameLabel} <strong>{$bankName}</strong></div>
                <div>{$accountHolderLabel} <strong>{$bankAccountHolder}</strong> - {$accountNumberLabel} <strong>{$bankAccountNumber}</strong></div>
                <p>{$finalizeNote}</p>
            </div>
        HTML,
        'mono_transfer' => <<<HTML
            <div class="space-y-2 text-sm leading-relaxed">
                <p>{$momoIntro}</p>
                <div>{$transferNoteLabel} 
                    <strong><span class="border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white">S$currentUserId</span></strong>               
                    <span x-data="{ textToCopy: 'S$currentUserId', copied: false, copyToClipboard() { navigator.clipboard.writeText(this.textToCopy).then(() => { this.copied = true; setTimeout(() => { this.copied = false }, 2000); }); } }">
                        <button @click="copyToClipboard()" class="text-[#A1A09A] hover:text-white" :title="copied ? '{$copiedTitle}' : '{$copyIdTitle}'" title="{$copyIdTitle}">
                            <svg x-show="!copied" class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 7.5V6.108c0-1.135.845-2.098 1.976-2.192.373-.03.748-.057 1.123-.08M15.75 18H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08M15.75 18.75v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5A3.375 3.375 0 0 0 6.375 7.5H5.25m11.9-3.664A2.251 2.251 0 0 0 15 2.25h-1.5a2.251 2.251 0 0 0-2.15 1.586m5.8 0c.065.21.1.433.1.664v.75h-6V4.5c0-.231.035-.454.1-.664M6.75 7.5H4.875c-.621 0-1.125.504-1.125 1.125v12c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V16.5a9 9 0 0 0-9-9Z"></path>
                            </svg>
                            <svg x-show="copied" class="size-4 text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75"></path>
                            </svg>
                        </button>
                    </span>
                </div>
                <div class="flex">
                    <img src="{$momoQrUrl}" alt="MoMo QR" class="w-40 h-auto rounded-md shadow-md" />
                </div>
                <div>{$accountHolderLabel}<strong> {$bankAccountHolder}</strong> - {$phoneNumberLabel}<strong> 0948924773</strong></div>
                <p>{$finalizeNote}</p>
            </div>
        HTML,
    ];
@endphp

<form method="POST" action="{{ route('wallet.deposit.store') }}" class="space-y-6" x-data="{
    method: '{{ old('method') }}' || '',
    instructions: @js($depositInstructions),
}">
    @csrf

    <div>
        <label for="deposit_method" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Payment Method') }}</label>
        <div class="mt-1">
            <select id="deposit_method" name="method" required class="w-full" x-model="method">
                <option value="">{{ __('Select a method') }}</option>
                @foreach (($depositMethods ?? []) as $value => $label)
                    <option value="{{ $value }}" @selected(old('method') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        @error('method')
            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
        @enderror
        <div class="mt-3 rounded-md border border-[#2f2f2c] bg-[#1b1b1a] px-4 py-3 text-sm text-[#EDEDEC]" x-show="method" x-cloak>
            <template x-if="instructions[method]">
                <div x-html="instructions[method]"></div>
            </template>
            <template x-if="!instructions[method]">
                <div>{{ __('No instructions available for this method.') }}</div>
            </template>
        </div>
    </div>

    <div>
        <label for="deposit_amount" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Amount') }}</label>
        <div class="mt-1">
            <input id="deposit_amount" name="amount" type="number" min="0" step="0.01" required value="{{ old('amount') }}" class="w-full">
        </div>
        <div class="mt-2 flex flex-wrap gap-2">
            @foreach ([10000, 50000, 100000, 300000, 1000000, 5000000] as $presetAmount)
                <button type="button" class="px-3 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded-md hover:bg-gray-200 transition" @click="document.getElementById('deposit_amount').value = '{{ $presetAmount }}'">
                    {{ number_format($presetAmount) }}
                </button>
            @endforeach
        </div>
        <p class="mt-2 text-xs text-[#A1A09A]">{{ __('Minimum deposit: :amount', ['amount' => $minimumDepositFormatted ?? '0']) }}</p>
        @error('amount')
            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="deposit_notes" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Notes (optional)') }}</label>
        <div class="mt-1">
            <textarea id="deposit_notes" name="notes" rows="4" class="w-full">{{ old('notes') }}</textarea>
        </div>
        <div class="mt-3 space-y-1 text-sm text-[#A1A09A]">
            <p>{{ __('Balance will be credited automatically within 10 minutes. Deposits made after 10 PM will be credited at 8 AM the next day.') }}</p>
            <p>{{ __('Support (Zalo): :contact', ['contact' => '+84 948 924 773']) }}</p>
            <p>{{ __('Support (Gmail): :contact', ['contact' => 'toan77770411@gmail.com']) }}</p>
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('wallet.dashboard') }}" class="inline-flex items-center px-4 py-3 border border-[#1f1f1d] bg-[#1f1f1d] rounded-md text-xs font-semibold uppercase tracking-widest text-white transition ease-in-out duration-150 hover:bg-[#2c2c2a] hover:border-[#2c2c2a] focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-[#0a0a0a] active:bg-[#1f1f1d] active:border-[#1f1f1d] focus:border-[#1f1f1d] disabled:opacity-50">
            {{ __('Cancel') }}
        </a>
        <button type="submit" class="inline-flex items-center px-4 py-3 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
            {{ __('Confirm Deposit') }}
        </button>
    </div>
</form>
