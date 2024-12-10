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
                                            <form id="crudForm" method="POST" action="{{ route('register') }}"
                                                class="text-center w-100" novalidate>
                                                @csrf

                                                <!-- Nombre -->
                                                <div class="mb-2 text-start">
                                                    <label for="name" class="form-label fw-bold">Nombre</label>
                                                    <input class="form-control" id="name" type="text"
                                                        name="name" placeholder="Tu nombre"
                                                        value="{{ old('name') }}" required autofocus
                                                        oninput="validateNameOrSurname('name', 'name-error')">
                                                    <small id="name-error" class="text-danger d-none">El nombre solo
                                                        puede contener letras, espacios, tildes, apóstrofos (') y
                                                        guiones (-).</small>
                                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                                </div>

                                                <!-- Apellido -->
                                                <div class="mb-2 text-start">
                                                    <label for="apellido" class="form-label fw-bold">Apellido</label>
                                                    <input class="form-control" id="apellido" type="text"
                                                        name="apellido" placeholder="Tu apellido"
                                                        value="{{ old('apellido') }}" required
                                                        oninput="validateNameOrSurname('apellido', 'apellido-error')">
                                                    <small id="apellido-error" class="text-danger d-none">El apellido
                                                        solo puede contener letras, espacios, tildes, apóstrofos (') y
                                                        guiones (-).</small>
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
                                                        name="password" placeholder="********" required minlength="8"
                                                        pattern="^(?=.*[a-zA-Z])(?=.*\d)(?=.*[.#$%&/()=?¿]).{8,}$"
                                                        oninput="validatePassword()"
                                                        title="La contraseña debe tener al menos 8 caracteres, incluyendo letras, números y al menos un carácter especial (., #, $, %, &, /, (, ), =, ?, ¿).">
                                                    <small id="password-error" class="text-danger d-none">
                                                        La contraseña debe tener al menos 8 caracteres, incluyendo
                                                        letras, números y al menos un carácter especial (., #, $, %, &,
                                                        /, (, ), =, ?, ¿).
                                                    </small>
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
                                                <button class="btn btn-primary d-block w-100 mb-2" type="button"
                                                    id="submitButton">Registrarse</button>


                                                <!-- Mensaje General de Error -->
                                                <div id="general-error" class="alert alert-danger d-none"
                                                    role="alert">
                                                    Por favor, corrige los campos resaltados antes de continuar.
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

    <script>
        // Validar nombres y apellidos
        function validateNameOrSurname(inputId, errorId) {
            const input = document.getElementById(inputId);
            const errorElement = document.getElementById(errorId);

            // Expresión regular: solo letras, espacios, tildes, apóstrofos y guiones
            const namePattern = /^[a-zA-ZÀ-ÿ\s'-]+$/;

            // Validar el valor del campo
            if (!namePattern.test(input.value.trim())) {
                errorElement.classList.remove('d-none'); // Mostrar mensaje de error
                input.classList.add('is-invalid'); // Resaltar campo con error
            } else {
                errorElement.classList.add('d-none'); // Ocultar mensaje de error
                input.classList.remove('is-invalid'); // Quitar resaltado de error
            }
        }

        // Validar contraseña
        function validatePassword() {
            const passwordInput = document.getElementById('password');
            const errorElement = document.getElementById('password-error');

            // Expresión regular: al menos una letra, un número, un carácter especial, mínimo 8 caracteres
            const passwordPattern = /^(?=.*[a-zA-Z])(?=.*\d)(?=.*[.#$%&/()=?¿]).{8,}$/;

            if (!passwordPattern.test(passwordInput.value.trim())) {
                errorElement.classList.remove('d-none'); // Mostrar mensaje de error
                passwordInput.classList.add('is-invalid');
            } else {
                errorElement.classList.add('d-none'); // Ocultar mensaje de error
                passwordInput.classList.remove('is-invalid');
            }
        }

        // Manejar envío del formulario
        document.getElementById('submitButton').addEventListener('click', function() {
            const form = document.getElementById('crudForm');
            const generalError = document.getElementById('general-error');
            let isValid = true;

            // Validar nombre y apellido
            validateNameOrSurname('name', 'name-error');
            validateNameOrSurname('apellido', 'apellido-error');

            // Validar contraseña
            validatePassword();

            // Validar todos los campos requeridos
            [...form.querySelectorAll('input, select')].forEach(input => {
                const errorElement = document.getElementById(`${input.id}-error`);
                if (!input.checkValidity() || input.classList.contains('is-invalid')) {
                    if (errorElement) errorElement.classList.remove('d-none'); // Mostrar mensaje de error
                    input.classList.add('is-invalid'); // Resaltar campo con error
                    isValid = false;
                } else {
                    if (errorElement) errorElement.classList.add('d-none'); // Ocultar mensaje de error
                    input.classList.remove('is-invalid'); // Quitar resaltado de error
                }
            });

            // Mostrar mensaje general si hay errores
            if (!isValid) {
                generalError.classList.remove('d-none');
            } else {
                generalError.classList.add('d-none');
                form.submit(); // Enviar el formulario si todo está válido
            }
        });

        // Validación en tiempo real mientras se escribe
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('input', function() {
                const errorElement = document.getElementById(`${this.id}-error`);
                if (this.checkValidity() && !this.classList.contains('is-invalid')) {
                    this.classList.remove('is-invalid');
                    if (errorElement) errorElement.classList.add('d-none');
                }
            });
        });
        // Validar RUT
        function validateRut() {
            const rutInput = document.getElementById('rut');
            const rutError = document.getElementById('rut-error');
            const rut = rutInput.value.replace(/[^0-9kK]/g, '').toUpperCase(); // Limpia el RUT
            const body = rut.slice(0, -1); // Números
            const dv = rut.slice(-1); // Dígito verificador

            if (body.length < 7 || body.length > 8) {
                rutError.classList.remove('d-none');
                rutInput.classList.add('is-invalid');
                return false;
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
                rutInput.classList.add('is-invalid');
                return false;
            }

            rutError.classList.add('d-none');
            rutInput.classList.remove('is-invalid');
            return true;
        }
    </script>

</x-guest-layout>
