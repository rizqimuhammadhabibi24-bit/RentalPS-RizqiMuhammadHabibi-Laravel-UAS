<x-guest-layout>
    <div class="mb-4 text-center">
        <h1 class="text-xl font-semibold text-gray-900">Login Rental PS</h1>
        <p class="mt-1 text-sm text-gray-600">Masuk untuk menyewa konsol atau mengelola rental.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="username" :value="__('Username')" />
            <x-text-input id="username" class="mt-1 block w-full" type="text" name="username"
                :value="old('username')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password"
                required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4 block">
            <label for="remember" class="inline-flex items-center">
                <input id="remember" type="checkbox" name="remember"
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>
        </div>

        <div class="mt-4 flex items-center justify-between">
            @if (Route::has('password.request'))
                <a class="rounded-md text-sm text-gray-600 underline hover:text-gray-900"
                    href="{{ route('password.request') }}">Lupa password?</a>
            @endif
            <x-primary-button>Login</x-primary-button>
        </div>
    </form>

    <p class="mt-5 text-center text-sm text-gray-600">
        Belum punya akun?
        <a class="font-medium text-indigo-600 underline hover:text-indigo-800" href="{{ route('register') }}">Daftar di sini</a>
    </p>
</x-guest-layout>
