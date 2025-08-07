<x-guest-layout>
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold">Welcome To <span class="text-purple-600">DoorPrize </span></h1>
        <p class="text-sm text-gray-600">Silakan login untuk melanjutkan</p>
    </div>
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" :value="'Email'" />
            <x-text-input id="email" class="block mt-1 w-full bg-blue-50" type="email" name="email"
                :value="old('email')" required autofocus />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="'Password'" />
            <x-text-input id="password" class="block mt-1 w-full bg-blue-50" type="password" name="password"
                required />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-4">
            @if (Route::has('password.request'))
                <a class="text-sm text-purple-600 hover:underline" href="{{ route('password.request') }}">
                    Lupa Password?
                </a>
            @endif

            <x-primary-button class="ml-3">
                {{ __('Login') }}
            </x-primary-button>
        </div>

        <div class="mt-6 text-center text-sm">
            Belum punya akun? <a href="{{ route('register') }}" class="text-purple-600 hover:underline">Register</a>
        </div>
    </form>
</x-guest-layout>
