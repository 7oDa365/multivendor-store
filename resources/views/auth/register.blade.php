<x-guest-layout>
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Create an account</h2>
        <p class="mt-1 text-sm text-gray-600">Join our marketplace today</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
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

        <!-- Admin registration -->
        <div class="mt-5 border-t pt-4">
            <label class="inline-flex items-center">
                <input id="is_admin" type="checkbox" name="is_admin" class="rounded text-indigo-600 shadow-sm focus:ring-indigo-500" />
                <span class="ms-2 text-sm font-medium text-gray-700">Register as admin</span>
            </label>
            <p class="text-xs text-gray-500 mt-1">Check this if you're an administrator joining the platform.</p>

            <div id="admin_code_row" class="mt-3 hidden">
                <x-input-label for="admin_code" :value="__('Admin Secret Code')" />
                <x-text-input id="admin_code" class="block mt-1 w-full" type="password" name="admin_code" :value="old('admin_code')" placeholder="Enter the admin secret code" />
                <x-input-error :messages="$errors->get('admin_code')" class="mt-2" />
            </div>
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center">
                {{ __('Create Account') }}
            </x-primary-button>
        </div>
    </form>

    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">Already have an account? <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-700 font-medium">Sign in here</a></p>
    </div>

    <script>
        (function(){
            const checkbox = document.getElementById('is_admin');
            const row = document.getElementById('admin_code_row');
            checkbox?.addEventListener('change', function(){
                if (this.checked) row.classList.remove('hidden'); else row.classList.add('hidden');
            });
        })();
    </script>
</x-guest-layout>
