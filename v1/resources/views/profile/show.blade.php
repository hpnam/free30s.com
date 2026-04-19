<x-base-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Cài đặt tài khoản & bảo mật') }}
        </h2>
    </x-slot>
    @include('orders._light-theme')

    @php
        $tabs = [];

        if (Laravel\Fortify\Features::canUpdateProfileInformation()) {
            $tabs['profile'] = __('Profile Information');
        }

        if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords())) {
            $tabs['password'] = __('Update Password');
        }

        if (Laravel\Fortify\Features::canManageTwoFactorAuthentication()) {
            $tabs['two-factor'] = __('Two-Factor Authentication');
        }

        $tabs['sessions'] = __('Browser Sessions');

        if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures()) {
            $tabs['delete'] = __('Delete Account');
        }

        $initialTab = array_key_first($tabs);
    @endphp
<div class="py-12">
    <div
        class="max-w-7xl mx-auto sm:px-6 lg:px-8"
        x-data="{ tab: '{{ $initialTab }}', tabMenuOpen: false, tabs: @js($tabs) }"
    >
    <div class="bg-white overflow-hidden">    
    <div class="p-6 lg:p-8 bg-white border border-gray-200">
        <div class="pb-3">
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
                        class="absolute inset-x-0 z-20 mt-1 w-full rounded-md border border-[#2f2f2c] bg-white shadow-xl"
                        role="listbox"
                    >
                        @foreach ($tabs as $key => $label)
                            <button
                                type="button"
                                @click="tab = '{{ $key }}'; tabMenuOpen = false"
                                class="w-full flex items-center justify-between px-4 py-2 text-sm uppercase tracking-wide text-left transition first:rounded-t-md last:rounded-b-md"
                                :class="tab === '{{ $key }}' ? 'text-[#EDEDEC] bg-[#1f1f1d]' : 'text-[#EDEDEC]/80 hover:text-[#EDEDECs] hover:bg-[#1f1f1d]'"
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

            <div class="hidden sm:flex flex-wrap gap-3">
                @foreach ($tabs as $key => $label)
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
        </div>

        <div class="mt-6 space-y-6">
            @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                <div x-show="tab === 'profile'" x-cloak class="bg-[#161615] border border-[#2f2f2c] p-6">
                    @livewire('profile.update-profile-information-form')
                </div>
            @endif

            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                <div x-show="tab === 'password'" x-cloak class="bg-[#161615] border border-[#2f2f2c] p-6">
                    @livewire('profile.update-password-form')
                </div>
            @endif

            @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                <div x-show="tab === 'two-factor'" x-cloak class="bg-[#161615] border border-[#2f2f2c] p-6">
                    @livewire('profile.two-factor-authentication-form')
                </div>
            @endif

            <div x-show="tab === 'sessions'" x-cloak class="bg-[#161615] border border-[#2f2f2c] p-6">
                @livewire('profile.logout-other-browser-sessions-form')
            </div>

            @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                <div x-show="tab === 'delete'" x-cloak class="bg-[#161615] border border-[#2f2f2c] p-6">
                    @livewire('profile.delete-user-form')
                </div>
            @endif
        </div>
    </div>
    </div>
    </div>
</div>
</x-base-layout>
