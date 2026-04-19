@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
        <ul class="space-y-1 text-sm font-medium">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="create_user_name" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Name') }}</label>
            <x-input id="create_user_name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
        </div>

        <div>
            <label for="create_user_email" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Email') }}</label>
            <x-input id="create_user_email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
        </div>

        <div>
            <label for="create_user_password" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Password') }}</label>
            <x-input id="create_user_password" class="block mt-1 w-full" type="password" name="password" required />
        </div>

        <div>
            <label for="create_user_password_confirmation" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Confirm Password') }}</label>
            <x-input id="create_user_password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
        </div>
    </div>

    <div class="border-t border-dashed border-gray-300 pt-6 flex justify-end">
        <button type="submit" class="inline-flex items-center px-4 py-3 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
            {{ __('Create User') }}
        </button>
    </div>
</form>
