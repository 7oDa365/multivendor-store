<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Add Funds') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p>Your current balance: ${{ auth()->user()->balance }}</p>

                    <form method="POST" action="{{ route('balance.add.post') }}" class="mt-4">
                        @csrf
                        <div>
                            <x-input-label for="amount" :value="__('Amount (USD)')" />
                            <x-text-input id="amount" name="amount" class="block mt-1 w-full" type="number" step="0.01" min="0.01" required />
                            <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-primary-button>{{ __('Add Funds') }}</x-primary-button>
                        </div>
                    </form>

                    <div class="mt-4">
                        <a href="{{ route('dashboard') }}" class="text-blue-500">Back to dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
