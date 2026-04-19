<x-base-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Edit Platform') }}: {{ $platform->name }}
        </h2>
    </x-slot>
    @include('orders._light-theme')

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden p-6">
                <div class="mt-6 space-y-6">
                    <form method="POST" action="{{ route('admin.platforms.update', $platform) }}" class="space-y-6">
                        @method('PUT')
                        @include('admin.platforms._form', ['platform' => $platform, 'buttonText' => __('Update')])
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-base-layout>
