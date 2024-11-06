<x-guest-layout>
    <header class="bg-primary masthead">
        <div class="container text-center" style="padding-top: 15px;margin-top: -81px;">
            <h3 class="fs-1 text-dark bg-white border rounded border-5 border-dark d-inline-block" style="margin-left: 65px;padding-right: 104px;padding-left: 65px;color: var(--bs-white);">Registro de Usuario</h3>
        </div>
        <section class="position-relative py-4 py-xl-5" style="padding-top: 2px;margin-top: -20px;">
            <div class="container" style="padding-top: 0px;">
                <div class="row m-auto">
                    <div class="col-6 m-auto"><img class="img-fluid border rounded border-5 border-dark" src="{{ asset('img/construccion-construcciones-eficientes.jpg') }}"></div>
                    <div class="col-md-6 col-xl-4">
                        <div class="card border-dark border rounded border-5 mb-5">
                            <div class="card-body d-flex flex-column align-items-center" style="margin-left: 12px;margin-top: -13px;">
                                <form method="POST" action="{{ route('register') }}" class="text-center" style="margin-top: 23px;">
                                    @csrf
                                    
                                    <!-- Nombre -->
                                    <div class="mb-3">
                                        <input class="form-control" type="text" name="name" placeholder="Nombre" value="{{ old('name') }}" required autofocus>
                                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                    </div>

                                    <!-- Apellido -->
                                    <div class="mb-3">
                                        <input class="form-control" type="text" name="apellido" placeholder="Apellido" value="{{ old('apellido') }}" required>
                                        <x-input-error :messages="$errors->get('apellido')" class="mt-2" />
                                    </div>

                                    <!-- Email -->
                                    <div class="mb-3">
                                        <input class="form-control" type="email" name="email" placeholder="correo@ejemplo.com" value="{{ old('email') }}" required>
                                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                    </div>

                                    <!-- Contraseña -->
                                    <div class="mb-3">
                                        <input class="form-control" type="password" name="password" placeholder="Contraseña" required>
                                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                    </div>

                                    <!-- Confirmar Contraseña -->
                                    <div class="mb-3">
                                        <input class="form-control" type="password" name="password_confirmation" placeholder="Confirmar Contraseña" required>
                                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                                    </div>

                                    <!-- Selección de Ciudad -->
                                    <div class="mb-3">
                                        <label for="ciudad_id" class="form-label">Ciudad</label>
                                        <select id="ciudad_id" name="ciudad_id" class="form-select" required>
                                            <optgroup label="Seleccione su ciudad">
                                                @foreach (App\Models\Ciudad::all() as $ciudad)
                                                    <option value="{{ $ciudad->id }}">{{ $ciudad->nombre }}</option>
                                                @endforeach
                                            </optgroup>
                                        </select>
                                        <x-input-error :messages="$errors->get('ciudad_id')" class="mt-2" />
                                    </div>

                                    <!-- Botón de Registro -->
                                    <div class="mb-3">
                                        <button class="btn btn-primary d-block w-100 mb-3" type="submit">Registrarse</button>
                                    </div>

                                    <!-- Enlace para usuarios ya registrados -->
                                    <a href="{{ route('login') }}">
                                        <span style="color: rgb(134, 142, 150);">¿Ya tienes cuenta?</span>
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

