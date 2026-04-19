<x-base-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Chỉnh sửa dịch vụ') }}: {{ $boosterService->name }}
        </h2>
    </x-slot>
    @include('orders._light-theme')

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden p-6">
                <div class="mt-6 space-y-6">
                    <form method="POST" action="{{ route('admin.booster-services.update', $boosterService) }}" class="space-y-6">
                        @method('PUT')
                        @include('admin.booster-services._form', ['service' => $boosterService, 'categories' => $categories, 'buttonText' => __('Update')])
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-base-layout>
