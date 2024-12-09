<x-guest-layout>
    <x-slot name="title">Recuperar Contraseña</x-slot>

    <header class="bg-primary masthead d-flex flex-column"
        style="min-height: 100vh; overflow: hidden; margin: 0; padding: 0;">
        <section class="flex-grow-1 d-flex align-items-center justify-content-center"
            style="height: 100%; margin: 0; padding: 0;">
            <div class="container h-100">
                <div class="row h-100 align-items-center justify-content-center">
                    <div class="col-md-6">
                        <div class="card shadow-lg border-0 rounded">
                            <div class="card-body p-4">
                                <h3 class="text-center text-primary mb-4">
                                    Recuperar Contraseña
                                </h3>

                                <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                                    {{ __('¿Olvidaste tu contraseña? No hay problema. Déjanos tu correo electrónico y te enviaremos un enlace para que puedas crear una nueva.') }}
                                </div>

                                <!-- Session Status -->
                                <x-auth-session-status class="mb-4" :status="session('status')" />

                                <form method="POST" action="{{ route('password.email') }}">
                                    @csrf

                                    <!-- Email Address -->
                                    <div class="mb-3">
                                        <x-input-label for="email" :value="__('Correo Electrónico')" />
                                        <x-text-input id="email" class="form-control" type="email" name="email"
                                            :value="old('email')" required autofocus />
                                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                    </div>

                                    <div class="d-flex justify-content-center mt-4">
                                        <button type="submit" class="btn btn-primary px-5">
                                            {{ __('Enviar Enlace') }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </header>
</x-guest-layout>
