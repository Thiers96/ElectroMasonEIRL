<x-app-layout>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="container">
        <h1 class="text-white">Historial de Consultas</h1>
        <div class="d-flex mb-3">
            <input type="text" class="form-control me-2" placeholder="Ingrese nombre de la consulta">
            <button class="btn btn-primary text-white me-2">Buscar</button>
            <button class="btn btn-success text-white">Crear Nueva Consulta</button>
            <button id="btnEliminar" class="btn btn-danger text-white ms-2">Eliminar</button>
        </div>

        <table class="table text-white block mt-1 w-full">
            <thead>
                <tr>
                    <th>Nombre Consulta</th>
                    <th>Detalle</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Seleccionar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($consultas as $consulta)
                    <tr>
                        <td>{{ $consulta->nombre_consulta }}</td>
                        <td>{{ $consulta->detalle }}</td>
                        <td>{{ \Carbon\Carbon::parse($consulta->fecha)->format('d/m/Y') }}</td>
                        <td><span class="badge bg-primary text-white">Pendiente</span></td>
                        <td><input type="checkbox" class="consulta-checkbox" data-id="{{ $consulta->id }}"></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Modal de confirmación --}}
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content text-white bg-dark">
                    <div class="modal-body text-center">
                        <p>¿Desea eliminar las consultas seleccionadas?</p>
                        <button type="button" id="confirmDelete" class="btn btn-primary text-white">Aceptar</button>
                        <button type="button" class="btn btn-secondary text-white" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script para mostrar el modal y procesar la eliminación -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mostrar el modal al hacer clic en el botón "Eliminar"
            document.querySelector('#btnEliminar').addEventListener('click', function() {
                var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
                deleteModal.show();
            });

            // Procesar la eliminación al hacer clic en "Aceptar" en el modal
            document.querySelector('#confirmDelete').addEventListener('click', function() {
                // Recoger los IDs de las consultas seleccionadas
                let selectedIds = [];
                document.querySelectorAll('.consulta-checkbox:checked').forEach(function(checkbox) {
                    selectedIds.push(checkbox.getAttribute('data-id'));
                });

                if (selectedIds.length > 0) {
                    // Enviar la solicitud de eliminación al backend usando AJAX
                    fetch('/consultas/eliminar', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ ids: selectedIds })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Recargar la página o actualizar la lista para reflejar los cambios
                            location.reload();
                        } else {
                            alert("Ocurrió un error al eliminar las consultas.");
                        }
                    })
                    .catch(error => console.error('Error:', error));
                } else {
                    alert("No ha seleccionado ninguna consulta para eliminar.");
                }
            });
        });
    </script>
</x-app-layout>
