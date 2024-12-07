<x-app-layout>
    <x-slot name="title">Inicio</x-slot>

    <header class="bg-primary masthead d-flex flex-column"
        style="min-height: 100vh; overflow-x: hidden; margin: 0; padding: 0;">
        <section class="flex-grow-1 d-flex align-items-center justify-content-center" style="margin-top: 50px;">
            <!-- Espacio superior añadido -->
            <div class="container h-100">
                <!-- Contenedor blanco para el carrusel y las tarjetas -->
                <div class="border border-dark rounded bg-white p-4">
                    <!-- Carrusel -->
                    <div class="container d-lg-flex justify-content-lg-center align-items-lg-center">
                        <div class="carousel slide border rounded border-5" data-bs-ride="false" id="carousel-1"
                            style="margin-top: 12px; margin-bottom: 18px;">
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

                    <!-- Tarjetas con fondo diferenciado y separación pequeña -->
                    <div class="container mt-4">
                        <div class="row row-cols-1 row-cols-md-2 g-2">
                            <!-- Primera tarjeta -->
                            <div class="col d-flex align-items-stretch">
                                <div class="card border rounded border-5 h-100"
                                    style="background-color: #f8f9fa; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                                    <div class="card-body d-flex flex-column">
                                        <h4 class="text-center card-title"><strong>Gestión de Proyectos</strong></h4>
                                        <p class="text-center card-text flex-grow-1">Administra los proyectos de la
                                            empresa de manera eficiente. Crea, edita y realiza seguimiento a cada uno de
                                            los proyectos, asegurando que todas las fases se desarrollen de forma
                                            óptima.
                                        </p>
                                        <div class="d-flex justify-content-center mt-auto">
                                            <a class="btn btn-primary" role="button"
                                                href="{{ route('gestion_proyectos') }}">Proyectos</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Segunda tarjeta -->
                            <div class="col d-flex align-items-stretch">
                                <div class="card border rounded border-5 h-100"
                                    style="background-color: #f8f9fa; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                                    <div class="card-body d-flex flex-column">
                                        <h4 class="text-center card-title"><strong>Gestión de Cotizaciones</strong></h4>
                                        <p class="text-center card-text flex-grow-1">Gestiona las cotizaciones enviadas
                                            a los clientes. Crea nuevas cotizaciones, asigna materiales y mano de obra,
                                            y genera PDF para una presentación profesional.
                                        </p>
                                        <div class="d-flex justify-content-center mt-auto">
                                            <a class="btn btn-primary" role="button"
                                                href="{{ route('gestion_cotizaciones') }}">Cotizaciones</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Tercera tarjeta -->
                            <div class="col d-flex align-items-stretch">
                                <div class="card border rounded border-5 h-100"
                                    style="background-color: #f8f9fa; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                                    <div class="card-body d-flex flex-column">
                                        <h4 class="text-center card-title"><strong>Gestión de Usuarios</strong></h4>
                                        <p class="text-center card-text flex-grow-1">Administra los usuarios de la
                                            plataforma, tanto clientes como administradores. Asegura un control adecuado
                                            de acceso a las funcionalidades del sistema.</p>
                                        <div class="d-flex justify-content-center mt-auto">
                                            <a class="btn btn-primary" role="button"
                                                href="{{ route('gestion_usuarios') }}">Usuarios</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Cuarta tarjeta -->
                            <div class="col d-flex align-items-stretch">
                                <div class="card border rounded border-5 h-100"
                                    style="background-color: #f8f9fa; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                                    <div class="card-body d-flex flex-column">
                                        <h4 class="text-center card-title"><strong>Gestión de Consultas</strong></h4>
                                        <p class="text-center card-text flex-grow-1">Gestiona las consultas realizadas
                                            por los clientes. Responde a sus dudas y proporciona asistencia para
                                            mantener
                                            una comunicación directa y eficiente.</p>
                                        <div class="d-flex justify-content-center mt-auto">
                                            <a class="btn btn-primary" role="button"
                                                href="{{ route('gestion_consultas_a') }}">Consultas</a>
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
