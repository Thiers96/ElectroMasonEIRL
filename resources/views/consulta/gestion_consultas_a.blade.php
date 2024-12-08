<x-app-layout>
    <x-slot name="title">Gestión de Consultas</x-slot>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <header class="bg-primary masthead">

        <div class="container">
            <h1 class="text-center bg-white border rounded shadow-lg p-3">Historial de Consultas</h1>


            <!-- Barra de búsqueda y botones -->
            <div class="container my-2">
                <div class="row pt-2 pb-2" style="background: rgba(255,255,255,0.46); border-radius: 12px;">
                    <div class="col">
                        <form method="GET" action="{{ route('gestion_consultas_a') }}">
                            <input class="border rounded" type="search" name="search" value="{{ request('search') }}"
                                placeholder="Nombre de la consulta" style="margin-left: 16px;">
                            <button class="btn btn-primary" type="submit"
                                style="background: #3e8ce4; margin-left: 19px;">Buscar</button>
                        </form>
                    </div>
                    <div class="col text-end">
                        <button id="btnEliminar" class="btn btn-danger" type="button" data-bs-toggle="modal"
                            data-bs-target="#deleteModal" style="margin-right: 21px;">Eliminar</button>
                    </div>
                </div>
            </div>

            <!-- Tabla de consultas -->
            <div class="table-responsive text-center border rounded" style="background: #ffffff;">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nombre Consulta</th>
                            <th>Detalle</th>
                            <th>Nombre Cliente</th>
                            <th>Empresa</th>
                            <th>Fecha</th>
                            <th>Selecciona</th>
                            <th>Estado Consulta</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($consultas as $consulta)
                            <tr>
                                <td>{{ $consulta->nombre_consulta }}</td>
                                <td>{{ $consulta->detalle }}</td>
                                <td>{{ $consulta->user->name }}</td>
                                <td>{{ $consulta->user->empresa ?? 'No asignada' }}</td>
                                <td>{{ \Carbon\Carbon::parse($consulta->fecha)->format('d/m/Y') }}</td>
                                <td class="d-flex justify-content-center" style="padding-top: 16px;">
                                    <input type="checkbox" class="consulta-checkbox" data-id="{{ $consulta->id }}">
                                </td>
                                <td>
                                    @if ($consulta->respuestas && $consulta->respuestas->isNotEmpty())
                                        <a href="{{ route('respuesta.show', ['id' => $consulta->respuestas->first()->id]) }}"
                                            class="btn btn-secondary">Ver Respuesta</a>
                                    @else
                                        <a href="{{ route('consulta.responder', ['id' => $consulta->id]) }}"
                                            class="btn btn-primary" style="background: rgba(76,24,188,0.61);">
                                            Responder
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>


            {{-- Modal de confirmación --}}
            <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content text-white bg-dark">
                        <div class="modal-body text-center">
                            <p>¿Desea eliminar las consultas seleccionadas?</p>
                            <button type="button" id="confirmDelete"
                                class="btn btn-primary text-white">Aceptar</button>
                            <button type="button" class="btn btn-secondary text-white"
                                data-bs-dismiss="modal">Cancelar</button>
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
                            fetch('/consulta/eliminar', {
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
                                        alert("Ocurrió un error al eliminar las consultas: " + data.message);
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    alert("Ocurrió un error inesperado. Por favor, intenta nuevamente.");
                                });
                        } else {
                            alert("No ha seleccionado ninguna consulta para eliminar.");
                        }
                    });
                });
            </script>
    </header>
</x-app-layout>
