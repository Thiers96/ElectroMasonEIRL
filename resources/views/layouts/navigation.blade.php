<nav class="navbar navbar-light navbar-expand-lg fixed-top bg-secondary text-uppercase" id="mainNav"
    style="height: 100px;">
    <div class="container-fluid">
        <img class="img-fluid border rounded-pill d-flex" src="{{ asset('img/Logo%20resized%203.jpg') }}" width="80"
            style="padding-top: 0px;margin-top: -5px;">
        <button data-bs-toggle="collapse" data-bs-target="#navbarResponsive"
            class="navbar-toggler text-white bg-primary navbar-toggler-right text-uppercase rounded"
            aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><i
                class="fa fa-bars"></i></button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item mx-0 mx-lg-1 d-flex align-items-center">
                    <a class="nav-link py-3 px-0 px-lg-3 rounded" href="{{ route('home') }}">
                        ElectroMason EIRL</a>
                    <a class="nav-link py-3 px-0 px-lg-3 rounded" href="{{ route('profile.edit') }}">
                        @auth
                            <span class="text-white ms-2">{{ Auth::user()->name }}</span>
                        @endauth
                    </a>
                </li>

                @auth
                    @if (Auth::user()->rol_id == 1)
                        {{-- Rol de Administrador --}}
                        <li class="nav-item d-lg-flex justify-content-lg-center align-items-lg-center mx-0 mx-lg-1">
                            <div class="nav-item dropdown justify-content-lg-start align-items-lg-start">
                                <a class="dropdown-toggle" aria-expanded="false" data-bs-toggle="dropdown" href="#"
                                    style="color: rgb(255,255,255);">Menu</a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item border rounded-0 border-2 border-dark"
                                        data-bss-hover-animate="pulse" href="{{ route('profile.edit') }}">Gestionar
                                        Cuenta</a>
                                    <a class="dropdown-item border rounded-0 border-2 border-dark"
                                        data-bss-hover-animate="pulse" href="{{ route('home') }}">Menu Principal</a>
                                    <a class="dropdown-item border rounded-0 border-2 border-dark"
                                        data-bss-hover-animate="pulse" href="{{ route('gestion_proyectos') }}">Gestion de
                                        Proyectos</a>
                                    <a class="dropdown-item border rounded-0 border-2 border-dark"
                                        data-bss-hover-animate="pulse" href="{{ route('gestion_cotizaciones') }}">Gestion de
                                        Cotizaciones</a>
                                    <a class="dropdown-item border rounded-0 border-2 border-dark"
                                        data-bss-hover-animate="pulse" href="{{ route('gestion_consultas_a') }}">Gestion de
                                        Consultas</a>
                                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="dropdown-item border rounded-0 border-2 border-dark"
                                            data-bss-hover-animate="pulse">Cerrar sesión</button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    @elseif (Auth::user()->rol_id == 2)
                        {{-- Rol de Cliente --}}
                        <li class="nav-item d-lg-flex justify-content-lg-center align-items-lg-center mx-0 mx-lg-1">
                            <div class="nav-item dropdown justify-content-lg-start align-items-lg-start">
                                <a class="dropdown-toggle" aria-expanded="false" data-bs-toggle="dropdown" href="#"
                                    style="color: rgb(255,255,255);">Menu</a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item border rounded-0 border-2 border-dark"
                                        data-bss-hover-animate="pulse" href="{{ route('profile.edit') }}">Gestionar
                                        Cuenta</a>
                                    <a class="dropdown-item border rounded-0 border-2 border-dark"
                                        data-bss-hover-animate="pulse" href="{{ route('home_c') }}">Menu Principal</a>
                                    <a class="dropdown-item border rounded-0 border-2 border-dark"
                                        data-bss-hover-animate="pulse" href="{{ route('gestion_proyectos_user') }}">Gestion
                                        de Proyectos</a>
                                    <a class="dropdown-item border rounded-0 border-2 border-dark"
                                        data-bss-hover-animate="pulse" href="{{ route('gestion_consultas_user') }}">Gestion
                                        de Consultas</a>
                                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="dropdown-item border rounded-0 border-2 border-dark"
                                            data-bss-hover-animate="pulse">Cerrar sesión</button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    @endif
                @endauth
            </ul>
        </div>
    </div>
</nav>
