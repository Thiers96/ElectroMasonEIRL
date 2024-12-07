<x-app-layout>
    <x-slot name="title">Inicio</x-slot>

    <header class="bg-primary masthead d-flex flex-column"
        style="min-height: 100vh; overflow-x: hidden; margin: 0; padding: 0;">
        <section class="d-flex align-items-center justify-content-center" style="margin-top: 50px;">
            <!-- Espacio superior añadido -->
            <div class="container py-3">
                <!-- Contenedor blanco para el carrusel y las tarjetas -->
                <div class="border border-dark rounded bg-white p-3">
                    <!-- Carrusel -->
                    <div class="container d-lg-flex justify-content-lg-center align-items-lg-center mb-3 mt-5">
                        <div class="carousel slide border rounded border-5" data-bs-ride="false" id="carousel-1">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img class="img-fluid w-100 d-block" alt="Slide Image"
                                        src="{{ asset('img/Tablero.jpg') }}">
                                </div>
                                <div class="carousel-item">
                                    <img class="img-fluid w-100 d-block"
                                        src="{{ asset('img/instalacion-electrica-domiciliaria_Resized.jpg') }}"
                                        alt="Slide Image">
                                </div>
                                <div class="carousel-item">
                                    <img class="img-fluid w-100 d-block"
                                        src="{{ asset('img/instalacion-electrica-vivienda-resized.jpg') }}"
                                        alt="Slide Image">
                                </div>
                            </div>
                            <a class="carousel-control-prev" href="#carousel-1" role="button" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                                <span class="visually-hidden">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carousel-1" role="button" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                                <span class="visually-hidden">Next</span>
                            </a>
                            <ol class="carousel-indicators">
                                <li data-bs-target="#carousel-1" data-bs-slide-to="0" class="active"></li>
                                <li data-bs-target="#carousel-1" data-bs-slide-to="1"></li>
                                <li data-bs-target="#carousel-1" data-bs-slide-to="2"></li>
                            </ol>
                        </div>
                    </div>

                    <!-- Tarjetas -->
                    <div class="container">
                        <!-- Fila superior -->
                        <div class="row g-2 justify-content-center">
                            <!-- Tarjeta de Gestión de Proyectos -->
                            <div class="col-md-5 d-flex align-items-stretch">
                                <div class="card border rounded border-5 h-100 d-flex flex-column"
                                    style="background-color: #f8f9fa; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                                    <div class="card-body d-flex flex-column">
                                        <h4 class="text-center card-title"><strong>Gestión de Proyectos</strong></h4>
                                        <p class="text-center card-text flex-grow-1">Revisa el historial de los
                                            proyectos que has solicitado y su progreso detallado.</p>
                                        <div class="d-flex justify-content-center mt-auto">
                                            <a class="btn btn-primary" role="button"
                                                href="{{ route('gestion_proyectos_user') }}">Proyectos</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Tarjeta de Gestión de Consultas -->
                            <div class="col-md-5 d-flex align-items-stretch">
                                <div class="card border rounded border-5 h-100 d-flex flex-column"
                                    style="background-color: #f8f9fa; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                                    <div class="card-body d-flex flex-column">
                                        <h4 class="text-center card-title"><strong>Gestión de Consultas</strong></h4>
                                        <p class="text-center card-text flex-grow-1">Consulta el estado de tus
                                            solicitudes y obtén respuestas a tus dudas.</p>
                                        <div class="d-flex justify-content-center mt-auto">
                                            <a class="btn btn-primary" role="button"
                                                href="{{ route('gestion_consultas_user') }}">Consultas</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Fila inferior -->
                        <div class="row mt-3 justify-content-center">
                            <div class="col-md-5 d-flex justify-content-center">
                                <div class="card border rounded border-5 h-100 d-flex flex-column"
                                    style="background-color: #f8f9fa; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                                    <div class="card-body d-flex flex-column">
                                        <h4 class="text-center card-title"><strong>Gestión de Usuario</strong></h4>
                                        <p class="text-center card-text flex-grow-1">Administra tus datos, cambia tu
                                            contraseña.</p>
                                        <div class="d-flex justify-content-center mt-auto">
                                            <a class="btn btn-primary" role="button"
                                                href="{{ route('profile.edit') }}">Usuario</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Fin del contenedor blanco -->
            </div>
        </section>
    </header>
</x-app-layout>
