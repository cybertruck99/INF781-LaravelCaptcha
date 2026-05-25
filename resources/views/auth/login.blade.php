<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h1 class="text-xl font-semibold text-gray-900 mb-4">Iniciar sesión</h1>


    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Correo electrónico" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="captcha" value="Código de verificación" />
            <div class="flex items-center gap-3 mt-1">
                <img src="{{ captcha_src('default') }}" id="captcha-img" alt="captcha" class="border rounded" />
                <button type="button"
                    onclick="document.getElementById('captcha-img').src='{{ captcha_src('default') }}?'+Math.random()"
                    class="text-sm text-indigo-600 underline">
                    Recargar
                </button>
            </div>
            <x-text-input id="captcha" class="block mt-2 w-full" type="text" name="captcha" required autocomplete="off" />
            <x-input-error :messages="$errors->get('captcha')" class="mt-2" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">Recordarme</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md" href="{{ route('password.request') }}">
                    ¿Olvidaste tu contraseña?
                </a>
            @endif
            <x-primary-button class="ms-3">Ingresar</x-primary-button>
        </div>
    </form>
</x-guest-layout>
