<x-guest-layout>
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Create admin account</h2>
        <p class="mt-1 text-sm text-gray-600">Register as an administrator</p>
    </div>

    <form method="POST" action="{{ route('register.admin.store') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Full Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Admin Secret Code -->
        <div class="mt-5 border-t pt-4">
            <x-input-label for="admin_code" :value="__('Admin Secret Code')" />
            <x-text-input id="admin_code" class="block mt-1 w-full" type="password" name="admin_code" required placeholder="Enter the admin secret code" />
            <x-input-error :messages="$errors->get('admin_code')" class="mt-2" />
            <p class="text-xs text-gray-500 mt-2">You must provide the correct admin secret code to register as an administrator.</p>
        </div>

        <div class="mt-6">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-black font-bold py-3 rounded-lg text-lg">
Create Admin Account
</button>

        </div>
    </form>

    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600"><a href="{{ route('landing') }}" class="text-indigo-600 hover:text-indigo-700">← Back to home</a></p>
    </div>
</x-guest-layout>
