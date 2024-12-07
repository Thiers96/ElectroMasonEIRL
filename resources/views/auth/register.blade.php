<x-guest-layout>
    <header class="bg-primary masthead d-flex flex-column"
        style="min-height: 100vh; overflow-x: hidden; margin: 0; padding: 0;">
        <section class="flex-grow-1 d-flex align-items-center justify-content-center" style="margin-top: 50px;">
            <!-- Espacio aumentado -->
            <div class="container h-100">
                <div class="row h-100 align-items-center justify-content-center">
                    <!-- Contenedor blanco ajustado -->
                    <div class="col-10 h-100">
                        <div class="border border-dark rounded bg-white h-100 d-flex flex-column overflow-hidden"
                            style="padding: 20px; height: auto;"> <!-- Ajustado para permitir scroll -->
                            <!-- Título -->
                            <div class="bg-light text-center border-bottom border-dark py-2">
                                <h3 class="fs-1 text-dark m-0">
                                    Registro de Usuario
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
                                            <form method="POST" action="{{ route('register') }}"
                                                class="text-center w-100">
                                                @csrf

                                                <!-- Nombre -->
                                                <div class="mb-2 text-start">
                                                    <label for="name" class="form-label fw-bold">Nombre</label>
                                                    <input class="form-control" id="name" type="text"
                                                        name="name" placeholder="Tu nombre"
                                                        value="{{ old('name') }}" required autofocus>
                                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                                </div>

                                                <!-- Apellido -->
                                                <div class="mb-2 text-start">
                                                    <label for="apellido" class="form-label fw-bold">Apellido</label>
                                                    <input class="form-control" id="apellido" type="text"
                                                        name="apellido" placeholder="Tu apellido"
                                                        value="{{ old('apellido') }}" required>
                                                    <x-input-error :messages="$errors->get('apellido')" class="mt-2" />
                                                </div>

                                                <!-- RUT -->
                                                <div class="mb-2 text-start">
                                                    <label for="rut" class="form-label fw-bold">RUT</label>
                                                    <input class="form-control" id="rut" type="text"
                                                        name="rut" placeholder="Ejemplo: 12345678-9"
                                                        value="{{ old('rut') }}" required onblur="validateRut()">
                                                    <x-input-error :messages="$errors->get('rut')" class="mt-2" />
                                                    <small id="rut-error" class="text-danger d-none">El RUT ingresado no
                                                        es válido.</small>
                                                </div>

                                                <!-- Empresa -->
                                                <div class="mb-2 text-start">
                                                    <label for="empresa" class="form-label fw-bold">Empresa
                                                        (opcional)</label>
                                                    <input class="form-control" id="empresa" type="text"
                                                        name="empresa" placeholder="Nombre de la empresa"
                                                        value="{{ old('empresa') }}">
                                                    <x-input-error :messages="$errors->get('empresa')" class="mt-2" />
                                                </div>

                                                <!-- Email -->
                                                <div class="mb-2 text-start">
                                                    <label for="email" class="form-label fw-bold">Correo
                                                        Electrónico</label>
                                                    <input class="form-control" id="email" type="email"
                                                        name="email" placeholder="correo@ejemplo.com"
                                                        value="{{ old('email') }}" required>
                                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                                </div>

                                                <!-- Contraseña -->
                                                <div class="mb-2 text-start">
                                                    <label for="password" class="form-label fw-bold">Contraseña</label>
                                                    <input class="form-control" id="password" type="password"
                                                        name="password" placeholder="********" required>
                                                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                                </div>

                                                <!-- Confirmar Contraseña -->
                                                <div class="mb-2 text-start">
                                                    <label for="password_confirmation"
                                                        class="form-label fw-bold">Confirmar Contraseña</label>
                                                    <input class="form-control" id="password_confirmation"
                                                        type="password" name="password_confirmation"
                                                        placeholder="********" required>
                                                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                                                </div>

                                                <!-- Selección de Ciudad -->
                                                <div class="mb-2 text-start">
                                                    <label for="ciudad_id" class="form-label fw-bold">Ciudad</label>
                                                    <select id="ciudad_id" name="ciudad_id" class="form-select"
                                                        required>
                                                        <optgroup label="Seleccione su ciudad">
                                                            @foreach (App\Models\Ciudad::all() as $ciudad)
                                                                <option value="{{ $ciudad->id }}">
                                                                    {{ $ciudad->nombre }}</option>
                                                            @endforeach
                                                        </optgroup>
                                                    </select>
                                                    <x-input-error :messages="$errors->get('ciudad_id')" class="mt-2" />
                                                </div>

                                                <!-- Botón de Registro -->
                                                <div class="mb-2">
                                                    <button class="btn btn-primary d-block w-100 mb-2"
                                                        type="submit">Registrarse</button>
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
                    </div>
                </div>
            </div>
        </section>
    </header>

    <!-- Validación de RUT con JavaScript -->
    <script>
        function validateRut() {
            const rutInput = document.getElementById('rut');
            const rutError = document.getElementById('rut-error');

            const rut = rutInput.value.replace(/[^0-9kK]/g, '').toUpperCase(); // Limpia el RUT
            const body = rut.slice(0, -1); // Números
            const dv = rut.slice(-1); // Dígito verificador

            if (body.length < 7 || body.length > 8) {
                rutError.classList.remove('d-none');
                return;
            }

            let sum = 0,
                factor = 2;
            for (let i = body.length - 1; i >= 0; i--) {
                sum += parseInt(body[i]) * factor;
                factor = factor === 7 ? 2 : factor + 1;
            }
            const expectedDv = 11 - (sum % 11);
            const computedDv = expectedDv === 11 ? '0' : expectedDv === 10 ? 'K' : expectedDv.toString();

            if (computedDv !== dv) {
                rutError.classList.remove('d-none');
                return;
            }

            rutError.classList.add('d-none');
        }
    </script>
</x-guest-layout>
