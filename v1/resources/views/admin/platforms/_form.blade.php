@csrf
@php
    $platform = $platform ?? null;
@endphp
<div class="space-y-6">
    <div>
        <label for="name" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Platform Name') }}</label>
        <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', optional($platform)->name)" required />
        <x-input-error for="name" class="mt-2" />
    </div>
    <div>
        <label for="code" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Platform Code') }}</label>
        <x-input id="code" class="block mt-1 w-full" type="text" name="code" :value="old('code', optional($platform)->code)" required />
        <x-input-error for="code" class="mt-2" />
    </div>
    <div>
        <label for="featured_image" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Featured Image URL') }}</label>
        <x-input id="featured_image" class="block mt-1 w-full" type="text" name="featured_image" :value="old('featured_image', optional($platform)->featured_image)" />
        <x-input-error for="featured_image" class="mt-2" />
    </div>
    <div>
        <label for="description" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Description') }}</label>
        <textarea id="description" name="description" rows="4" class="form-textarea mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('description', optional($platform)->description) }}</textarea>
        <x-input-error for="description" class="mt-2" />
    </div>
</div>
<div class="flex items-center justify-end mt-6">
    <a href="{{ route('admin.platforms.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">{{ __('Cancel') }}</a>
    <x-button>
        {{ $buttonText ?? __('Save') }}
    </x-button>
</div>
