<x-base-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Điều hành người dùng') }}
        </h2>
    </x-slot>
    @include('orders._light-theme')

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @php
                $userTabs = [
                    'list' => __('User Directory'),
                    'create' => __('Add User'),
                ];
                $activeTab = request('tab', $errors->any() ? 'create' : 'list');
            @endphp

            <div class="orders-surface overflow-hidden border border-[#2f2f2c]">
                <div class="p-6 lg:p-8 bg-white" x-data="{ tab: '{{ $activeTab }}' }">
                    @if (session('success'))
                        <div class="mb-4 p-4 bg-emerald-100 text-emerald-800 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="pb-3 flex gap-4 border-b border-[#e4e2dc]">
                        @foreach ($userTabs as $key => $label)
                            <button
                                type="button"
                                @click="tab = '{{ $key }}'"
                                class="px-4 py-2 text-sm font-semibold uppercase tracking-wide transition border-b-2"
                                :class="tab === '{{ $key }}' ? 'text-[#1f1f1d] border-[#1f1f1d]' : 'text-[#8b8a85] border-transparent hover:text-[#1f1f1d]'">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-6 space-y-6">
                        <div x-show="tab === 'list'" x-cloak class="orders-surface bg-white border border-[#2f2f2c] p-6">
                            <div class='space-y-6'>
                                <form method="GET" class="flex flex-wrap gap-3 items-center">
                                    <div>
                                        <label for="search" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Search') }}</label>
                                        <input id="search" type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="mt-1 w-48 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="{{ __('Name or email') }}">
                                    </div>
                                    <div>
                                        <label for="role" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Role') }}</label>
                                        <select id="role" name="role" class="mt-1 w-40 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                            <option value="">{{ __('All') }}</option>
                                            <option value="admin" @selected(($filters['role'] ?? '') === 'admin')>{{ __('Administrator') }}</option>
                                            <option value="user" @selected(($filters['role'] ?? '') === 'user')>{{ __('User') }}</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="created_from" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('From') }}</label>
                                        <input id="created_from" type="date" name="created_from" class="mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" value="{{ $filters['created_from'] ?? '' }}">
                                    </div>
                                    <div>
                                        <label for="created_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('To') }}</label>
                                        <input id="created_to" type="date" name="created_to" class="mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" value="{{ $filters['created_to'] ?? '' }}">
                                    </div>
                                    <div>
                                        <label for="filter_date_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                                        <button type="submit" class="inline-flex items-center justify-center px-5 py-3 mt-1 border border-[#1f1f1d] bg-[#1f1f1d] text-xs font-semibold uppercase tracking-widest text-white transition ease-in-out duration-150 hover:bg-[#2c2c2a] hover:border-[#2c2c2a] focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-[#0a0a0a] active:bg-[#1f1f1d] active:border-[#1f1f1d] focus:border-[#1f1f1d] disabled:opacity-50 rounded-none">
                                            {{ __('Filter') }}
                                        </button>
                                    </div>
                                    <div>
                                        <label for="filter_date_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                                        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center px-5 py-3 mt-1 border border-[#1f1f1d] bg-[#1f1f1d] text-xs font-semibold uppercase tracking-widest text-white transition ease-in-out duration-150 hover:bg-[#2c2c2a] hover:border-[#2c2c2a] focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-[#0a0a0a] active:bg-[#1f1f1d] active:border-[#1f1f1d] focus:border-[#1f1f1d] disabled:opacity-50 rounded-none">
                                            {{ __('Reset') }}
                                        </a>
                                    </div>
                                </form>

                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-[#e4e2dc]">
                                        <thead class="bg-[#f9f8f6]">
                                            <tr>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-[#5c5b56] uppercase tracking-wider">{{ __('Name') }}</th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-[#5c5b56] uppercase tracking-wider">{{ __('Email') }}</th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-[#5c5b56] uppercase tracking-wider">{{ __('Role') }}</th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-[#5c5b56] uppercase tracking-wider">{{ __('Balance') }}</th>
                                                <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-[#5c5b56] uppercase tracking-wider">
                                                    {{ __('Actions') }}
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-[#f0efea]">
                                            @foreach ($users as $user)
                                                <tr>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->name }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->email }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                        @if ($user->is_admin)
                                                            <span class="inline-flex items-center gap-1 font-semibold text-rose-600">
                                                                {{ __('Administrator') }}
                                                            </span>
                                                        @else
                                                            <span class="font-medium text-gray-600">
                                                                {{ __('User') }}
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        @php
                                                            $balanceFloat = $user->wallet?->balanceFloat;
                                                        @endphp
                                                        @if ($balanceFloat !== null)
                                                            {{ number_format((float) $balanceFloat, 2) }}
                                                        @else
                                                            <span class="text-xs text-gray-400 uppercase tracking-wide">—</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900">
                                                        <a href="{{ route('admin.users.edit', $user) }}" class="font-semibold text-[#1f1f1d] hover:text-[#FF4433] transition">{{ __('Edit') }}</a>
                                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block ml-4" onsubmit="return confirm('{{ __('Are you sure you want to delete this user?') }}');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="font-semibold text-[#FF4433] hover:opacity-80 transition">{{ __('Delete') }}</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <div class="mt-4 px-6 py-4">
                                        {{ $users->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div x-show="tab === 'create'" x-cloak class="orders-surface bg-white border border-[#2f2f2c] p-6">
                            @include('admin.users.partials.create-form')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-base-layout>
