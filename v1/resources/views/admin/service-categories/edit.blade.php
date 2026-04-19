<x-base-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Chỉnh sửa danh mục dịch vụ') }}: {{ $serviceCategory->name }}
        </h2>
    </x-slot>
    @include('orders._light-theme')

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden p-6">
                <div class="mt-6 space-y-6">
                    <form method="POST" action="{{ route('admin.service-categories.update', $serviceCategory) }}" class="space-y-6">
                        @method('PUT')
                        @include('admin.service-categories._form', ['category' => $serviceCategory, 'platforms' => $platforms, 'buttonText' => __('Update')])
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-base-layout>
