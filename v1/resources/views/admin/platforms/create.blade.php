<x-base-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Add Platform') }}
        </h2>
    </x-slot>
    @include('orders._light-theme')

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden p-6">
                <div class="mt-6 space-y-6">
                    <form method="POST" action="{{ route('admin.platforms.store') }}" class="space-y-6">
                        @include('admin.platforms._form', ['platform' => null, 'buttonText' => __('Create')])
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-base-layout>
