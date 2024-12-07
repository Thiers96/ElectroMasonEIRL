<x-app-layout>
    <x-slot name="header">
        <h2 class="text-center mt-5 mb-4 fw-bold text-dark">
            {{ __('Perfil de Usuario') }}
        </h2>
    </x-slot>

    <header style="margin-top: 100px; background-color: #00bfa5;"> <!-- Fondo verde ajustado -->
        <div class="py-4">
            <div class="d-flex justify-content-center"> <!-- Centrado del contenido -->
                <div class="w-100" style="max-width: 45%;"> <!-- Limitar el ancho a 80% del contenedor -->

                    <!-- Información del Perfil -->
                    <section class="bg-light rounded shadow p-4 mb-4">
                        <header>
                            <h3 class="fw-bold text-dark mb-3">
                                {{ __('Información del Perfil') }}
                            </h3>
                            <p class="text-muted mb-4">
                                {{ __('Actualiza tu información de perfil y dirección de correo.') }}
                            </p>
                        </header>

                        <form method="post" action="{{ route('profile.update') }}" class="mb-4">
                            @csrf
                            @method('patch')

                            <!-- Nombre -->
                            <div class="mb-3">
                                <label for="name" class="form-label">{{ __('Nombre') }}</label>
                                <input id="name" name="name" type="text" class="form-control"
                                    value="{{ old('name', $user->name) }}" required autofocus>
                                @error('name')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Correo Electrónico -->
                            <div class="mb-3">
                                <label for="email" class="form-label">{{ __('Correo Electrónico') }}</label>
                                <input id="email" name="email" type="email" class="form-control"
                                    value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror

                                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                                    <div class="mt-3">
                                        <p class="text-warning">
                                            {{ __('Tu dirección de correo no está verificada.') }}

                                            <button form="send-verification"
                                                class="btn btn-link p-0 text-decoration-none text-warning">
                                                {{ __('Haz clic aquí para reenviar el correo de verificación.') }}
                                            </button>
                                        </p>

                                        @if (session('status') === 'verification-link-sent')
                                            <p class="text-success mt-2">
                                                {{ __('Un nuevo enlace de verificación se ha enviado a tu correo.') }}
                                            </p>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <!-- RUT -->
                            <div class="mb-3">
                                <label for="rut" class="form-label">{{ __('RUT') }}</label>
                                <input id="rut" name="rut" type="text" class="form-control"
                                    value="{{ old('rut', $user->rut) }}" required>
                                @error('rut')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Empresa -->
                            <div class="mb-3">
                                <label for="empresa" class="form-label">{{ __('Empresa') }}</label>
                                <input id="empresa" name="empresa" type="text" class="form-control"
                                    value="{{ old('empresa', $user->empresa) }}">
                                @error('empresa')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Ciudad -->
                            <div class="mb-3">
                                <label for="ciudad_id" class="form-label">{{ __('Ciudad') }}</label>
                                <select id="ciudad_id" name="ciudad_id" class="form-select">
                                    @foreach ($ciudades as $ciudad)
                                        <option value="{{ $ciudad->id }}"
                                            {{ $user->ciudad_id == $ciudad->id ? 'selected' : '' }}>
                                            {{ $ciudad->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ciudad_id')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Botón Guardar -->
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">{{ __('Guardar') }}</button>
                            </div>
                        </form>
                    </section>

                    <!-- Actualizar Contraseña -->
                    <section class="bg-light rounded shadow p-4 mb-4">
                        <header>
                            <h3 class="fw-bold text-dark mb-3">
                                {{ __('Actualizar Contraseña') }}
                            </h3>
                            <p class="text-muted mb-4">
                                {{ __('Asegúrate de usar una contraseña segura y larga.') }}
                            </p>
                        </header>

                        <form method="post" action="{{ route('password.update') }}">
                            @csrf
                            @method('put')

                            <div class="mb-3">
                                <label for="current_password" class="form-label">{{ __('Contraseña Actual') }}</label>
                                <input id="current_password" name="current_password" type="password"
                                    class="form-control">
                                @error('current_password')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">{{ __('Nueva Contraseña') }}</label>
                                <input id="password" name="password" type="password" class="form-control">
                                @error('password')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation"
                                    class="form-label">{{ __('Confirmar Contraseña') }}</label>
                                <input id="password_confirmation" name="password_confirmation" type="password"
                                    class="form-control">
                                @error('password_confirmation')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">{{ __('Guardar') }}</button>
                            </div>
                        </form>
                    </section>

                    <!-- Eliminar Cuenta -->
                    <section class="bg-light rounded shadow p-4">
                        <header>
                            <h3 class="fw-bold text-dark mb-3">
                                {{ __('Eliminar Cuenta') }}
                            </h3>
                            <p class="text-muted mb-4">
                                {{ __('Una vez eliminada tu cuenta, todos tus datos serán eliminados permanentemente. Por favor, asegúrate de descargar cualquier dato que quieras conservar.') }}
                            </p>
                        </header>

                        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
                            {{ __('Eliminar Cuenta') }}
                        </button>

                        <!-- Modal de confirmación para eliminar cuenta -->
                        <div class="modal fade" id="confirmDeleteModal" tabindex="-1"
                            aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="post" action="{{ route('profile.destroy') }}">
                                        @csrf
                                        @method('delete')
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="confirmDeleteModalLabel">
                                                {{ __('¿Estás seguro de que deseas eliminar tu cuenta?') }}
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>
                                                {{ __('Una vez eliminada tu cuenta, todos sus recursos y datos serán eliminados permanentemente. Introduce tu contraseña para confirmar que deseas eliminar permanentemente tu cuenta.') }}
                                            </p>
                                            <div class="mb-3">
                                                <label for="password"
                                                    class="form-label">{{ __('Contraseña') }}</label>
                                                <input id="password" name="password" type="password"
                                                    class="form-control" placeholder="{{ __('Contraseña') }}">
                                                @error('password')
                                                    <div class="text-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                {{ __('Cancelar') }}
                                            </button>
                                            <button type="submit" class="btn btn-danger">
                                                {{ __('Eliminar Cuenta') }}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </header>
</x-app-layout>
