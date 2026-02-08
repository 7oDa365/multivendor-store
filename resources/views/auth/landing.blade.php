<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-50 via-white to-slate-100 px-4">
        <div class="w-full max-w-3xl bg-white rounded-2xl shadow-lg border border-gray-100 p-10">

            <!-- Header -->
            <div class="text-center mb-10">
                <h1 class="text-3xl font-semibold text-gray-900 tracking-tight">
                    {{ config('app.name', 'Store') }}
                </h1>
                <p class="mt-2 text-sm text-gray-500">
                    Simple multi-vendor marketplace platform
                </p>
            </div>

            <!-- Content -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                <!-- User Section -->
                <div class="p-6 rounded-xl bg-slate-50 border border-slate-200">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4 text-center uppercase tracking-wide">
                        User Access
                    </h3>

                    <div class="space-y-3">
                        <a href="{{ route('login.user') }}"
                           class="block w-full text-center py-2.5 rounded-lg bg-indigo-500 hover:bg-indigo-600 text-white text-sm font-medium transition">
                            Login
                        </a>

                        <a href="{{ route('register.user') }}"
                           class="block w-full text-center py-2.5 rounded-lg border border-indigo-400 text-indigo-600 hover:bg-indigo-50 text-sm font-medium transition">
                            Register
                        </a>
                    </div>
                </div>

                <!-- Admin Section -->
                <div class="p-6 rounded-xl bg-slate-50 border border-slate-200">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4 text-center uppercase tracking-wide">
                        Admin Access
                    </h3>

                    <div class="space-y-3">
                        <a href="{{ route('login.admin') }}"
                           class="block w-full text-center py-2.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium transition">
                            Login
                        </a>

                        <a href="{{ route('register.admin') }}"
                           class="block w-full text-center py-2.5 rounded-lg border border-amber-400 text-amber-600 hover:bg-amber-50 text-sm font-medium transition">
                            Register
                        </a>
                    </div>
                </div>

            </div>

            <!-- Footer -->
            <p class="mt-8 text-xs text-gray-400 text-center">
                Admin registration requires authorization.
            </p>

        </div>
    </div>
</x-guest-layout>
