<x-guest-layout>
    <x-slot name="title">Iniciar Sesión</x-slot>

    <header class="bg-primary masthead d-flex flex-column"
        style="min-height: 100vh; overflow: hidden; margin: 0; padding: 0;">
        <section class="flex-grow-1 d-flex align-items-center justify-content-center"
            style="height: 100%; margin: 0; padding: 0;">
            <div class="container h-100">
                <div class="row h-100 align-items-center justify-content-center">
                    <!-- Contenedor blanco ajustado -->
                    <div class="col-10 h-100">
                        <div class="border border-dark rounded bg-white h-100 d-flex flex-column overflow-hidden"
                            style="padding: 20px; height: 95%;"> <!-- Ajustado para eliminar espacio sobrante -->
                            <!-- Título -->
                            <div class="bg-light text-center border-bottom border-dark py-2">
                                <h3 class="fs-1 text-dark m-0">
                                    {{ $title ?? 'Iniciar Sesión' }}
                                </h3>
                            </div>
                            <div class="row flex-grow-1">
                                <!-- Imagen -->
                                <div class="col-md-6 h-100 p-0 d-flex align-items-center justify-content-center">
                                    <div class="w-100 h-100 overflow-hidden">
                                        <img class="img-fluid w-100 h-100"
                                            src="{{ asset('img/construccion-construcciones-eficientes.jpg') }}"
                                            style="object-fit: cover; border-right: 1px solid #000;">
                                    </div>
                                </div>
                                <!-- Formulario -->
                                <div class="col-md-6 col-xl-6 h-100 d-flex align-items-center justify-content-center">
                                    <div class="card border-0 w-100 h-100">
                                        <div
                                            class="card-body d-flex flex-column align-items-center justify-content-between">
                                            <div class="bs-icon-xl bs-icon-circle bs-icon-primary bs-icon my-2">
                                                <i class="bi bi-person"></i>
                                            </div>
                                            <form class="text-center w-100" method="POST"
                                                action="{{ route('login') }}">
                                                @csrf
                                                <!-- Campo de correo -->
                                                <div class="mb-2 text-start">
                                                    <label for="email" class="form-label fw-bold">Correo
                                                        electrónico</label>
                                                    <input class="form-control" id="email" type="email"
                                                        name="email" placeholder="email@email.com" required>
                                                </div>
                                                <!-- Campo de contraseña -->
                                                <div class="mb-2 text-start">
                                                    <label for="password" class="form-label fw-bold">Contraseña</label>
                                                    <input class="form-control" id="password" type="password"
                                                        name="password" placeholder="********" required>
                                                </div>
                                                <!-- Botón de inicio de sesión -->
                                                <div class="mb-2">
                                                    <button class="btn btn-primary d-block w-100" type="submit">Iniciar
                                                        Sesión</button>
                                                </div>
                                                <!-- Opciones adicionales -->
                                                <a class="btn btn-primary d-block w-100 mb-2" role="button"
                                                    href="{{ route('register') }}">Registrarse</a>
                                                <a href="{{ route('password.request') }}">
                                                    <span class="text-muted">Recuperar Contraseña</span>
                                                </a>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </header>
</x-guest-layout>
