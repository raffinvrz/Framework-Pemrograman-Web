<x-guest-layout>
    <div class="text-center mb-6">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-20 mx-auto">
        <h1 class="text-2xl font-bold mt-4">Selamat Datang di {{ config('app.name') }}</h1>
        <p class="text-gray-600">Silakan login untuk melanjutkan</p>
    </div>

    <!-- Form login default Breeze -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <x-auth-validation-errors class="mb-4" :errors="$errors" />

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <!-- email -->
        <div>
            <x-label for="email" :value="__('Email')" />
            <x-input id="email" class="block mt-1 w-full" type="email" name="email" required autofocus />
        </div>

        <!-- password -->
        <div class="mt-4">
            <x-label for="password" :value="__('Password')" />
            <x-input id="password" class="block mt-1 w-full" type="password" name="password" required />
        </div>

        <!-- button -->
        <div class="flex items-center justify-end mt-4">
            <x-button class="ml-3">
                {{ __('Log in') }}
            </x-button>
        </div>
    </form>
</x-guest-layout>
