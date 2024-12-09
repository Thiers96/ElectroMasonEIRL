<x-guest-layout>
    <header class="bg-primary masthead d-flex flex-column"
        style="min-height: 100vh; overflow: hidden; margin: 0; padding: 0;">
        <section class="flex-grow-1 d-flex align-items-center justify-content-center"
            style="height: 100%; margin: 0; padding: 0;">
            <div class="container h-100">
                <div class="row h-100 align-items-center justify-content-center">
                    <div class="col-md-8 col-lg-6">
                        <div class="card shadow-lg border-0 rounded-lg">
                            <div class="card-body text-center">
                                <h3 class="mb-4 text-gray-800">{{ __('Verifica tu correo electrónico') }}</h3>
                                <p class="text-gray-600 dark:text-gray-400">
                                    {{ __('Gracias por registrarte. Por favor, revisa tu bandeja de entrada y haz clic en el enlace de verificación. Si no has recibido el correo, puedes reenviar otro.') }}
                                </p>

                                @if (session('status') == 'verification-link-sent')
                                    <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
                                        {{ __('Se ha enviado un nuevo enlace de verificación a tu correo.') }}
                                    </div>
                                @endif

                                <div class="mt-4">
                                    <form method="POST" action="{{ route('verification.send') }}">
                                        @csrf
                                        <button type="submit" class="btn text-white"
                                            style="background-color: #007BFF; border: none; padding: 10px 20px; border-radius: 5px;">
                                            {{ __('Reenviar correo de verificación') }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                                        @csrf
                                        <button type="submit" class="btn btn-link text-black"
                                            style="text-decoration: none; font-size: 14px;">
                                            {{ __('Cerrar sesión') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </header>
</x-guest-layout>
