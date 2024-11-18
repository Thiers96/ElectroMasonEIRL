<x-app-layout>
    <x-slot name="title">Inicio</x-slot>

    <header class="bg-primary masthead">
        <div class="container d-lg-flex justify-content-lg-center align-items-lg-center"
            style="margin-top: -89px;padding-bottom: 0px;">
            <div class="carousel slide border rounded border-5 border-dark" data-bs-ride="false" id="carousel-1"
                style="margin-top: 12px;margin-bottom: 18px;">
                <div class="carousel-inner">
                    <div class="carousel-item active"><img class="img-fluid w-100 d-block" alt="Slide Image"
                            src="{{ asset('img/Tablero.jpg') }}"></div>
                    <div class="carousel-item"><img class="img-fluid w-100 d-block"
                            src="{{ asset('img/instalacion-electrica-domiciliaria_Resized.jpg') }}"
                            alt="Slide Image"></div>
                    <div class="carousel-item"><img class="img-fluid w-100 d-block"
                            src="{{ asset('img/instalacion-electrica-vivienda-resized.jpg') }}"
                            alt="Slide Image"></div>
                </div>
                <a class="carousel-control-prev" href="#carousel-1" role="button" data-bs-slide="prev"><span
                        class="carousel-control-prev-icon"></span><span class="visually-hidden">Previous</span></a>
                <a class="carousel-control-next" href="#carousel-1" role="button" data-bs-slide="next"><span
                        class="carousel-control-next-icon"></span><span class="visually-hidden">Next</span></a>
                <ol class="carousel-indicators">
                    <li data-bs-target="#carousel-1" data-bs-slide-to="0" class="active"></li>
                    <li data-bs-target="#carousel-1" data-bs-slide-to="1"></li>
                    <li data-bs-target="#carousel-1" data-bs-slide-to="2"></li>
                </ol>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="card border-dark border rounded border-5">
                        <div class="card-body">
                            <h4 class="text-center card-title"><strong>Gestión de Proyectos</strong></h4>
                            <p class="text-center card-text">Nullam id dolor id nibh ultricies vehicula ut id elit...</p>
                            <div class="d-flex justify-content-center">
                                <a class="btn btn-primary" role="button" href="{{ route('gestion_proyectos')}}">Proyectos</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card border-dark border rounded border-5">
                        <div class="card-body">
                            <h4 class="text-center card-title"><strong>Gestión de Cotizaciones</strong></h4>
                            <p class="text-center card-text">Nullam id dolor id nibh ultricies vehicula ut id elit...</p>
                            <div class="d-flex justify-content-center">
                                <a class="btn btn-primary" role="button" href="{{ route('gestion_cotizaciones')}}">Cotizaciones</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container" style="margin-top: 16px;">
            <div class="row">
                <div class="col">
                    <div class="card border-dark border rounded border-5">
                        <div class="card-body">
                            <h4 class="text-center card-title"><strong>Gestión de Usuarios</strong><br></h4>
                            <p class="text-center card-text">Nullam id dolor id nibh ultricies vehicula ut id elit. Cras justo odio, dapibus ac facilisis in, egestas eget quam. Donec id elit non mi porta gravida at eget metus.</p>
                            <div class="d-flex justify-content-center"><a class="btn btn-primary" role="button" href="{{ route('gestion_usuarios') }}">Usuarios</a></div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card border-dark border rounded border-5">
                        <div class="card-body">
                            <h4 class="text-center card-title"><strong>Gestión de Consultas</strong><br></h4>
                            <p class="text-center card-text">Nullam id dolor id nibh ultricies vehicula ut id elit. Cras justo odio, dapibus ac facilisis in, egestas eget quam. Donec id elit non mi porta gravida at eget metus.</p>
                            <div class="d-flex justify-content-center"><a class="btn btn-primary" role="button" href="{{ route('gestion_consultas_a') }}">Consultas</a></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
</x-app-layout>
