<x-guest-layout>
    <div class="max-w-md mx-auto mt-8 p-6 bg-white shadow-md dark:bg-gray-800 rounded-lg">
        <h2 class="text-2xl font-bold text-center text-gray-800 dark:text-gray-200">
            {{ __('Confirm Password') }}
        </h2>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400 text-center">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </p>

        <form method="POST" action="{{ route('password.confirm') }}" class="mt-6">
            @csrf

            <!-- Password -->
            <div class="mb-4">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                    autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex justify-end mt-4">
                <x-primary-button>
                    {{ __('Confirm') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
