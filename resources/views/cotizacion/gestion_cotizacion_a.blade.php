<x-app-layout>
    <x-slot name="title">Gestión de Cotizaciones</x-slot>

    <header class="bg-primary masthead">
        <div class="container">
            <h1 class="text-center bg-white border rounded shadow-lg p-3">Historial de Cotizaciones</h1>


            <!-- Barra de búsqueda y botones -->
            <div class="container my-2">
                <div class="row p-2" style="background: rgba(255,255,255,0.46); border-radius: 12px;">
                    <div class="col">
                        <form method="GET" action="{{ route('gestion_cotizaciones') }}">
                            <input class="border rounded" type="search" name="search"
                                placeholder="Nombre de la Cotización" value="{{ request('search') }}"
                                style="width: 200px;">
                            <button style="background: #3e8ce4; margin-left: 19px;" class="btn btn-primary" type="submit">Buscar</button>
                        </form>
                    </div>
                    <div class="col text-end">
                        <a class="btn btn-primary" style="background: #3e8ce4; margin-right: 19px;" href="{{ route('cotizaciones.create') }}">Crear</a>
                        <button class="btn btn-danger" type="button" data-bs-toggle="modal"
                            data-bs-target="#modal-1">Eliminar</button>
                    </div>
                </div>
            </div>


            <!-- Modal de confirmación para eliminar -->
            <div class="modal fade" id="modal-1" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Atención</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>¿Desea eliminar las cotizaciones seleccionadas?</p>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-info" data-bs-dismiss="modal">Cancelar</button>
                            <button id="confirmDelete" class="btn btn-danger">Eliminar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de cotizaciones -->
            <div class="table-responsive text-center border rounded" style="background: #ffffff;">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nombre Cotización</th>
                            <th>Detalle</th>
                            <th>Nombre Cliente</th>
                            <th>Fecha</th>
                            <th>Vista Previa</th>
                            <th>Seleccionar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cotizaciones as $cotizacion)
                            <tr>
                                <td>{{ $cotizacion->nombre_cotizacion }}</td>
                                <td>{{ $cotizacion->detalle }}</td>
                                <td>{{ $cotizacion->cliente->name ?? 'Sin asignar' }}</td>
                                <td>{{ $cotizacion->fecha->format('d/m/Y') }}</td>
                                <td>
                                    @if ($cotizacion->adjunto)
                                        <a href="{{ Storage::url($cotizacion->adjunto) }}" target="_blank"
                                            style="color: black;">Ver PDF</a>
                                    @endif
                                </td>
                                <td><input type="checkbox" name="selected[]" value="{{ $cotizacion->id }}"></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">No se encontraron cotizaciones.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </header>

    <!-- Script para eliminar cotizaciones seleccionadas -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Manejar el clic en el botón de eliminar en el modal
            document.querySelector('#confirmDelete').addEventListener('click', function() {
                // Recoger los IDs de las cotizaciones seleccionadas
                let selectedIds = [];
                document.querySelectorAll('input[name="selected[]"]:checked').forEach(function(checkbox) {
                    selectedIds.push(checkbox.value);
                });

                if (selectedIds.length > 0) {
                    // Enviar la solicitud de eliminación al backend usando AJAX
                    fetch('/cotizacion/eliminar', {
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
                                alert("Ocurrió un error al eliminar las cotizaciones: " + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert("Ocurrió un error inesperado. Por favor, intenta nuevamente.");
                        });
                } else {
                    alert("No ha seleccionado ninguna cotización para eliminar.");
                }
            });
        });
    </script>

</x-app-layout>
