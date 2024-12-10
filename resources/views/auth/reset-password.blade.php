<x-guest-layout>
    <div class="max-w-md mx-auto mt-8 p-6 bg-white shadow-md dark:bg-gray-800 rounded-lg">
        <h2 class="text-2xl font-bold text-center text-gray-800 dark:text-gray-200">
            {{ __('Restablecer Contraseña') }}
        </h2>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400 text-center">
            {{ __('Ingresa tu nueva contraseña y confirma para restablecer el acceso a tu cuenta.') }}
        </p>

        <form method="POST" action="{{ route('password.store') }}" class="mt-6">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div class="mb-4">
                <x-input-label for="email" :value="__('Correo Electrónico')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)"
                    required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mb-4">
                <x-input-label for="password" :value="__('Nueva Contraseña')" />
                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                    autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <x-input-label for="password_confirmation" :value="__('Confirmar Contraseña')" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                    name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex justify-center mt-4">
                <x-primary-button>
                    {{ __('Restablecer Contraseña') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
