<x-base-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Thêm dịch vụ Booster') }}
        </h2>
    </x-slot>
    @include('orders._light-theme')

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden">
                <div class="p-6 lg:p-8 bg-white border border-gray-200">
                    <div class="mt-6 space-y-6">
                        <form method="POST" action="{{ route('admin.booster-services.store') }}" class="space-y-6">
                            @include('admin.booster-services._form', ['categories' => $categories, 'buttonText' => __('Create')])
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-base-layout>
