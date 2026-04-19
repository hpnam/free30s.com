<x-base-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Quản lý dịch vụ Booster') }}
        </h2>
    </x-slot>
    @include('orders._light-theme')

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-end mb-4">
                <a href="{{ route('admin.booster-services.create') }}" class="inline-flex items-center px-4 py-3 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                    {{ __('Add Service') }}
                </a>
            </div>

            <div class="bg-white overflow-hidden">
                <div class="p-6 lg:p-8 bg-white border border-gray-200 space-y-6">
                    <h3 class="text-2xl font-semibold mb-6">{{ __('List Of Services') }}</h3>
                    @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 border border-green-300 rounded">
                        {{ session('success') }}
                    </div>
                    @endif
                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('admin.booster-services.index') }}" class="flex flex-wrap gap-3 items-center">
                        <div>
                            <label for="filter_status" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Search') }}</label>
                            <input
                                id="search"
                                type="text"
                                name="search"
                                class="block w-full mt-1 border-[#3E3E3A] bg-[#111110] text-[#EDEDEC] placeholder-[#A1A09A] focus:border-[#6E6E6A] focus:ring-[#6E6E6A] rounded-none shadow-none auth-input"
                                placeholder="{{ __('Search by name/code...') }}"
                                value="{{ request('search') }}"
                            />
                        </div>
                        <div class="min-w-48">
                            <label for="filter_status" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Status') }}</label>
                            <select name="status" id="status" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full mt-1">
                                <option value="">-- {{ __('All Statuses') }} --</option>
                                <option value="enable" @selected(request('status') == 'enable')>{{ __('Enable') }}</option>
                                <option value="disable" @selected(request('status') == 'disable')>{{ __('Disable') }}</option>
                                <option value="maintenance" @selected(request('status') == 'maintenance')>{{ __('Maintenance') }}</option>
                            </select>
                        </div>
                        <div class="min-w-48">
                            <label for="filter_status" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Operation Mode') }}</label>
                            <select name="operation_mode" id="operation_mode" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full mt-1">
                                <option value="">-- {{ __('All Modes') }} --</option>
                                <option value="automation" @selected(request('operation_mode') == 'automation')>{{ __('Automation') }}</option>
                                <option value="manual" @selected(request('operation_mode') == 'manual')>{{ __('Manual') }}</option>
                            </select>
                        </div>
                        <div class="min-w-48">
                            <label for="category_id" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Category') }}</label>
                            <select name="category_id" id="category_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full mt-1">
                                <option value="">-- {{ __('All Categories') }} --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((int) request('category_id') === $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="filter_date_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                            <button type="submit" class="inline-flex items-center justify-center px-5 py-3 mt-1 border border-[#1f1f1d] bg-[#1f1f1d] text-xs font-semibold uppercase tracking-widest text-white transition ease-in-out duration-150 hover:bg-[#2c2c2a] hover:border-[#2c2c2a] focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-[#0a0a0a] active:bg-[#1f1f1d] active:border-[#1f1f1d] focus:border-[#1f1f1d] disabled:opacity-50 rounded-none">
                                {{ __('Filter') }}
                            </button>
                        </div>
                        <div>
                            <label for="filter_date_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                            <a href="{{ route('admin.booster-services.index') }}" class="inline-flex items-center justify-center px-5 py-3 mt-1 border border-[#1f1f1d] bg-[#1f1f1d] text-xs font-semibold uppercase tracking-widest text-white transition ease-in-out duration-150 hover:bg-[#2c2c2a] hover:border-[#2c2c2a] focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-[#0a0a0a] active:bg-[#1f1f1d] active:border-[#1f1f1d] focus:border-[#1f1f1d] disabled:opacity-50 rounded-none">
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
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Unit Price') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Mode') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Categories') }}</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($services as $service)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $service->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $service->code }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($service->unit_price, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $modeStyles = [
                                                    'automation' => ['label' => __('Automation'), 'class' => 'text-emerald-500 dark:text-emerald-500'],
                                                    'manual' => ['label' => __('Manual'), 'class' => 'text-amber-500 dark:text-amber-500'],
                                                ];
                                                $modeKey = $service->operation_mode;
                                                $modeDefinition = $modeStyles[$modeKey] ?? [
                                                    'label' => __(ucfirst($modeKey ?? __('Unknown'))),
                                                    'class' => 'text-gray-500 dark:text-gray-300',
                                                ];
                                            @endphp
                                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wide {{ $modeDefinition['class'] }}">
                                                {{ $modeDefinition['label'] }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $statusStyles = [
                                                    'enable' => ['label' => __('Enable'), 'class' => 'text-white bg-emerald-600 dark:bg-emerald-600'],
                                                    'disable' => ['label' => __('Disable'), 'class' => 'text-white bg-red-600 dark:bg-red-600'],
                                                    'maintenance' => ['label' => __('Maintenance'), 'class' => 'text-white bg-amber-600 dark:bg-amber-600'],
                                                ];
                                                $statusKey = $service->status;
                                                $statusDefinition = $statusStyles[$statusKey] ?? [
                                                    'label' => __(ucfirst($statusKey ?? __('Unknown'))),
                                                    'class' => 'text-white bg-gray-500 dark:bg-gray-300',
                                                ];
                                            @endphp
                                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wide px-2 py-1 rounded-md {{ $statusDefinition['class'] }}">
                                                {{ $statusDefinition['label'] }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($service->categories->isEmpty())
                                                <span class="text-xs text-gray-400">{{ __('No category') }}</span>
                                            @else
                                                <div class="flex flex-wrap gap-1">
                                                    @foreach ($service->categories as $category)
                                                        <span class="inline-flex items-center px-2 py-0.5 text-xs rounded-full bg-gray-100 text-gray-700">{{ $category->name }}</span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('admin.booster-services.edit', $service) }}" class="font-medium text-indigo-600 dark:text-indigo-500 hover:underline">{{ __('Edit') }}</a>
                                            <form action="{{ route('admin.booster-services.destroy', $service) }}" method="POST" class="inline-block ml-4" onsubmit="return confirm('{{ __('Are you sure you want to delete this service?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-medium text-red-600 dark:text-red-500 hover:underline">{{ __('Delete') }}</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                                            {{ __('No services found.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $services->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-base-layout>
