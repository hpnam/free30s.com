@csrf
@php
    $category = $category ?? null;
    $platforms = $platforms ?? collect();
@endphp
<div class="space-y-6">
    <div>
        <label for="platform_id" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Platform') }}</label>
        <select
            id="platform_id"
            name="platform_id"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
            required
        >
            <option value="">{{ __('Select a platform') }}</option>
            @foreach ($platforms as $platform)
                <option
                    value="{{ $platform->id }}"
                    @selected((int) old('platform_id', optional($category)->platform_id) === $platform->id)
                >
                    {{ $platform->name }}
                </option>
            @endforeach
        </select>
        <x-input-error for="platform_id" class="mt-2" />
    </div>
    <div>
        <label for="name" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Category Name') }}</label>
        <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', optional($category)->name)" required />
        <x-input-error for="name" class="mt-2" />
    </div>
    <div>
        <label for="code" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Category Code') }}</label>
        <x-input id="code" class="block mt-1 w-full" type="text" name="code" :value="old('code', optional($category)->code)" required />
        <x-input-error for="code" class="mt-2" />
    </div>
    <div>
        <label for="featured_image" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Featured Image URL') }}</label>
        <x-input id="featured_image" class="block mt-1 w-full" type="text" name="featured_image" :value="old('featured_image', optional($category)->featured_image)" />
        <x-input-error for="featured_image" class="mt-2" />
    </div>
    <div>
        <label for="description" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Description') }}</label>
        <textarea id="description" name="description" rows="4" class="form-textarea mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('description', optional($category)->description) }}</textarea>
        <x-input-error for="description" class="mt-2" />
    </div>
</div>
<div class="flex items-center justify-end mt-6">
    <a href="{{ route('admin.service-categories.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">{{ __('Cancel') }}</a>
    <x-button>
        {{ $buttonText ?? __('Save') }}
    </x-button>
</div>
