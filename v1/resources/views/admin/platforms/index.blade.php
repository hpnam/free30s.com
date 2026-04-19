<x-base-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Manage Platforms') }}
        </h2>
    </x-slot>
    @include('orders._light-theme')

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-end mb-4">
                <a href="{{ route('admin.platforms.create') }}" class="inline-flex items-center px-4 py-3 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                    {{ __('Add Platform') }}
                </a>
            </div>

            <div class="bg-white overflow-hidden">
                <div class="p-6 lg:p-8 bg-white border border-gray-200 space-y-6">
                    <h3 class="text-2xl font-semibold mb-6">{{ __('List Of Platforms') }}</h3>
                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 border border-green-300 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="GET" action="{{ route('admin.platforms.index') }}" class="flex flex-wrap gap-3 items-end">
                        <div>
                            <label for="search" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Search') }}</label>
                            <input
                                id="search"
                                type="text"
                                name="search"
                                class="block w-full mt-1 border-[#3E3E3A] bg-[#111110] text-[#EDEDEC] placeholder-[#A1A09A] focus:border-[#6E6E6A] focus:ring-[#6E6E6A] rounded-none shadow-none auth-input"
                                placeholder="{{ __('Search by name/code...') }}"
                                value="{{ request('search') }}"
                            />
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                            <button type="submit" class="inline-flex items-center justify-center px-5 py-3 mt-1 border border-[#1f1f1d] bg-[#1f1f1d] text-xs font-semibold uppercase tracking-widest text-white transition ease-in-out duration-150 hover:bg-[#2c2c2a] hover:border-[#2c2c2a] focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-[#0a0a0a] active:bg-[#1f1f1d] active:border-[#1f1f1d] focus:border-[#1f1f1d] disabled:opacity-50 rounded-none">
                                {{ __('Filter') }}
                            </button>
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                            <a href="{{ route('admin.platforms.index') }}" class="inline-flex items-center justify-center px-5 py-3 mt-1 border border-[#1f1f1d] bg-[#1f1f1d] text-xs font-semibold uppercase tracking-widest text-white transition ease-in-out duration-150 hover:bg-[#2c2c2a] hover:border-[#2c2c2a] focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-[#0a0a0a] active:bg-[#1f1f1d] active:border-[#1f1f1d] focus:border-[#1f1f1d] disabled:opacity-50 rounded-none">
                                {{ __('Reset') }}
                            </a>
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Name') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Code') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Description') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Featured Image') }}</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($platforms as $platform)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap font-semibold">{{ $platform->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $platform->code }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap max-w-xs text-sm text-gray-600">
                                            {{ \Illuminate\Support\Str::limit($platform->description, 120) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($platform->featured_image)
                                                <a href="{{ $platform->featured_image }}" target="_blank" class="text-indigo-600 hover:underline">
                                                    {{ __('View') }}
                                                </a>
                                            @else
                                                <span class="text-xs text-gray-400">{{ __('N/A') }}</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-4">
                                            <a href="{{ route('admin.platforms.edit', $platform) }}" class="font-medium text-indigo-600 dark:text-indigo-500 hover:underline">{{ __('Edit') }}</a>
                                            <form action="{{ route('admin.platforms.destroy', $platform) }}" method="POST" class="inline-block" onsubmit="return confirm('{{ __('Are you sure you want to delete this platform?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-medium text-red-600 dark:text-red-500 hover:underline">{{ __('Delete') }}</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                                            {{ __('No platforms found.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $platforms->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-base-layout>
