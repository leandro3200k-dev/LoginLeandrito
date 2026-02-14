<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
          <x-input-label for="email" :value="__('Correo ')" style="color: #000000 !important; font-weight: bold;" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Contraseña')" style="color: #000000 !important; font-weight: bold;" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
     <div class="block mt-4">
    <label for="remember_me" class="inline-flex items-center">
        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500" name="remember">
        <span class="ms-2 text-sm text-black font-bold">{{ __('Recordarmelo') }}</span>
    </label>
</div>

        <div class="flex flex-col items-center justify-center mt-6">
    <x-primary-button class="w-full justify-center bg-green-600 hover:bg-green-700 active:bg-green-800 focus:bg-green-700">
        {{ __('Iniciar sesión') }} →
    </x-primary-button>

    @if (Route::has('register'))
        <a class="mt-4 text-sm text-white hover:text-gray-200 underline decoration-1 underline-offset-4" href="{{ route('register') }}">
            {{ __('Crear cuenta') }}
        </a>
    @endif


            <x-primary-button class="ms-3">
                {{ __('registrarse') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
