<x-app-layout>
    <x-slot name="title">Gestión de Usuarios</x-slot>

    <header class="bg-primary masthead">
        <div class="container">
            <h1 class="text-center bg-white border rounded shadow-lg p-3">Gestión de Usuarios Registrados</h1>


            <!-- Barra de búsqueda y botones -->
            <div class="container my-2">
                <div class="row pt-2 pb-2" style="background: rgba(255,255,255,0.46); border-radius: 12px;">
                    <div class="col">
                        <form method="GET" action="{{ route('gestion_usuarios') }}">
                            <input class="border rounded" type="search" name="search" placeholder="Nombre del Usuario"
                                value="{{ request('search') }}" style="margin-left: 16px;">
                            <button class="btn btn-primary" type="submit"
                                style="background: #3e8ce4; margin-left: 19px;">Buscar</button>
                        </form>
                    </div>
                    <div class="col text-end">
                        <button id="btnEliminar" class="btn btn-danger" type="button" data-bs-toggle="modal"
                            data-bs-target="#modal-1" style="margin-right: 21px;">Eliminar</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal de confirmación para eliminar -->
        <div class="modal fade" id="modal-1" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Atención</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>¿Desea eliminar los usuarios seleccionados?</p>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-info" data-bs-dismiss="modal">Cancelar</button>
                        <button id="confirmDelete" class="btn btn-danger">Eliminar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de usuarios -->
        <div class="container my-3">
            <div class="table-responsive text-center border rounded" style="background: #ffffff;">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Empresa</th>
                            <th>Fecha de Registro</th>
                            <th>Seleccionar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usuarios as $usuario)
                            <tr>
                                <td>{{ $usuario->name }}</td>
                                <td>{{ $usuario->email }}</td>
                                <td>{{ $usuario->empresa ?? 'Sin Empresa' }}</td>
                                <td>{{ $usuario->created_at ? $usuario->created_at->format('d/m/Y') : 'Sin fecha' }}
                                </td>
                                <td><input type="checkbox" name="selected[]" value="{{ $usuario->id }}"></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">No se encontraron usuarios.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </header>

    <!-- Script para eliminar usuarios seleccionados -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Manejar el clic en el botón de eliminar en el modal
            document.querySelector('#confirmDelete').addEventListener('click', function() {
                // Recoger los IDs de los usuarios seleccionados
                let selectedIds = [];
                document.querySelectorAll('input[name="selected[]"]:checked').forEach(function(checkbox) {
                    selectedIds.push(checkbox.value);
                });

                if (selectedIds.length > 0) {
                    // Enviar la solicitud de eliminación al backend usando AJAX
                    fetch('/usuarios/eliminar', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .getAttribute('content')
                            },
                            body: JSON.stringify({
                                ids: selectedIds
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Recargar la página o actualizar la lista para reflejar los cambios
                                location.reload();
                            } else {
                                alert("Ocurrió un error al eliminar los usuarios: " + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert("Ocurrió un error inesperado. Por favor, intenta nuevamente.");
                        });
                } else {
                    alert("No ha seleccionado ningún usuario para eliminar.");
                }
            });
        });
    </script>

</x-app-layout>
