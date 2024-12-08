<x-app-layout>
    <x-slot name="title">Gestión de Proyectos</x-slot>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <header class="bg-primary masthead">
        <div class="container">
            <h1 class="text-center bg-white border rounded shadow-lg p-3">Historial de Proyectos</h1>

            <!-- Barra de búsqueda y botones -->
            <div class="container my-2">
                <div class="row p-2" style="background: rgba(255,255,255,0.46); border-radius: 12px;">
                    <div class="col">
                        <input class="border rounded" type="search" placeholder="Nombre del Proyecto"
                            style="margin-left: 16px;">
                        <button class="btn btn-primary" type="button"
                            style="background: #3e8ce4; margin-left: 19px;">Buscar</button>
                    </div>
                    <div class="col text-end">
                        <a class="btn btn-primary" role="button"
                            style="background: rgb(62,140,228); margin-right: 15px;"
                            href="{{ route('proyectos.create') }}">Crear</a>
                        <button id="btnEliminar" class="btn btn-danger" type="button" data-bs-toggle="modal"
                            data-bs-target="#deleteModal">Eliminar</button>
                    </div>
                </div>
            </div>

            <div class="table-responsive text-center border rounded" style="background: #ffffff;">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nombre Proyecto</th>
                            <th>Detalle</th>
                            <th>Nombre Cliente</th>
                            <th>Fecha</th>
                            <th>Fase</th>
                            <th>Editar</th>
                            <th>Selecciona</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($proyectos as $proyecto)
                            <tr>
                                <td>{{ $proyecto->nombre_proyecto }}</td>
                                <td>{{ $proyecto->detalle }}</td>
                                <td>
                                    @if ($proyecto->cliente)
                                        {{ $proyecto->cliente->name }} {{ $proyecto->cliente->apellido ?? '' }}
                                    @else
                                        No asignado
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($proyecto->fecha_ini)->format('d/m/Y') }}</td>
                                <td>{{ $proyecto->fase->nombre ?? 'Fase no asignada' }}</td>
                                <td>
                                    <a href="{{ route('proyectos.edit', $proyecto->id) }}"
                                        class="btn btn-primary btn-sm">
                                        Editar
                                    </a>
                                </td>
                                <td class="d-flex justify-content-center" style="padding-top: 16px;">
                                    <input type="checkbox" class="proyecto-checkbox" data-id="{{ $proyecto->id }}">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Modal de confirmación para eliminación --}}
            <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content text-white bg-dark">
                        <div class="modal-body text-center">
                            <p>¿Desea eliminar los proyectos seleccionados?</p>
                            <button type="button" id="confirmDelete"
                                class="btn btn-primary text-white">Aceptar</button>
                            <button type="button" class="btn btn-secondary text-white"
                                data-bs-dismiss="modal">Cancelar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Script para mostrar el modal y procesar la eliminación/edición -->
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Mostrar el modal al hacer clic en el botón "Eliminar"
                    document.querySelector('#btnEliminar').addEventListener('click', function() {
                        var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
                        deleteModal.show();
                    });

                    // Procesar la eliminación al hacer clic en "Aceptar" en el modal
                    document.querySelector('#confirmDelete').addEventListener('click', function() {
                        // Recoger los IDs de los proyectos seleccionados
                        let selectedIds = [];
                        document.querySelectorAll('.proyecto-checkbox:checked').forEach(function(checkbox) {
                            selectedIds.push(checkbox.getAttribute('data-id'));
                        });

                        if (selectedIds.length > 0) {
                            // Enviar la solicitud de eliminación al backend usando AJAX
                            fetch('/proyectos/eliminar', {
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
                                        location.reload(); // Recargar la página para actualizar la lista
                                    } else {
                                        alert("Ocurrió un error al eliminar los proyectos.");
                                    }
                                })
                                .catch(error => console.error('Error:', error));
                        } else {
                            alert("No ha seleccionado ningún proyecto para eliminar.");
                        }
                    });

                    // Procesar la edición al hacer clic en el botón "Editar"
                    document.querySelector('#btnEditar').addEventListener('click', function() {
                        // Recoger los IDs de los proyectos seleccionados
                        let selectedIds = [];
                        document.querySelectorAll('.proyecto-checkbox:checked').forEach(function(checkbox) {
                            selectedIds.push(checkbox.getAttribute('data-id'));
                        });

                        if (selectedIds.length === 1) {
                            // Redirigir al formulario de edición del proyecto seleccionado
                            window.location.href = '/proyectos/' + selectedIds[0] + '/edit';
                        } else if (selectedIds.length > 1) {
                            alert("Por favor, seleccione solo un proyecto para editar.");
                        } else {
                            alert("No ha seleccionado ningún proyecto para editar.");
                        }
                    });
                });
            </script>
    </header>
</x-app-layout>
