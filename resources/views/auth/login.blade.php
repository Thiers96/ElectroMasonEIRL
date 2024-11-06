<x-guest-layout>
    <x-slot name="title">Iniciar Sesión</x-slot>

    <header class="bg-primary masthead">
        <div class="container text-center" style="margin-top: -81px; padding-top: 15px;">
            <h3 class="fs-1 text-dark bg-white border rounded border-5 border-dark d-inline-block"
                style="padding-right: 104px; padding-left: 65px;">
                {{ $title ?? 'Iniciar Sesión' }}
            </h3>
        </div>
        <section class="position-relative py-4 py-xl-5" style="padding-top: 2px; margin-top: -20px;">
            <div class="container" style="padding-top: 0px;">
                <div class="row m-auto">
                    <div class="col-6 m-auto">
                        <img class="img-fluid border rounded border-5 border-dark"
                            src="{{ asset('img/construccion-construcciones-eficientes.jpg') }}">
                    </div>
                    <div class="col-md-6 col-xl-4">
                        <div class="card border-dark border rounded border-5 mb-5">
                            <div class="card-body d-flex flex-column align-items-center"
                                style="margin-left: 12px; margin-top: -13px;">
                                <div class="bs-icon-xl bs-icon-circle bs-icon-primary bs-icon my-4">
                                    <i class="bi bi-person"></i>
                                </div>
                                <form class="text-center" method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <input class="form-control" type="email" name="email"
                                            placeholder="email@email.com" required="">
                                    </div>
                                    <div class="mb-3">
                                        <input class="form-control" type="password" name="password"
                                            placeholder="Contraseña" required="">
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary d-block w-100" type="submit">Iniciar
                                            Sesión</button>
                                    </div>
                                    <a class="btn btn-primary d-block w-100" role="button"
                                        href="{{ route('register') }}" style="margin-bottom: 8px;">Registrarse</a>
                                    <a href="{{ route('password.request') }}" style="padding-top: 0px;">
                                        <span style="color: rgb(134, 142, 150);">Recuperar Contraseña</span>
                                    </a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </header>
</x-guest-layout>
