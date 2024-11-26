<x-app-layout>
    <x-slot name="title">Gestión Consultas</x-slot>
    <header class="bg-primary masthead">

        <!-- Modal de confirmación para eliminar -->
        <div class="modal fade" role="dialog" tabindex="-1" id="modal-1">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Atención</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-lg-flex justify-content-lg-center">
                        <p>¿Desea eliminar las consultas seleccionadas?</p>
                    </div>
                    <div class="modal-footer">
                        <div class="container">
                            <div class="row">
                                <div class="col d-lg-flex justify-content-lg-center align-items-lg-center">
                                    <button class="btn btn-info" type="button"
                                        data-bs-dismiss="modal">Cancelar</button>
                                </div>
                                <div class="col d-lg-flex justify-content-lg-center align-items-lg-center">
                                    <button class="btn btn-danger" id="delete-button" type="button">Eliminar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Encabezado de la página -->
        <div class="container">
            <h1 class="text-center bg-white border rounded shadow-lg p-3">Historial de Consultas</h1>

            <!-- Barra de búsqueda y botones de acción -->
            <div class="container">
                <div class="row pt-2 pb-2" style="background: rgba(255,255,255,0.46);border-radius: 5px;">
                    <div class="col">
                        <form method="GET" action="{{ route('gestion_consultas_user') }}" class="d-flex">
                            <input class="border rounded" type="search" name="search"
                                placeholder="Nombre de la consulta" style="margin-left: 16px;">
                            <button class="btn btn-primary" type="submit"
                                style="background: #3e8ce4;margin-left: 19px;">Buscar</button>
                        </form>
                    </div>
                    <div class="col text-end">
                        <a class="btn btn-primary" role="button"
                            style="margin-right: 36px;background: rgb(62,140,228);"
                            href="{{ route('consultas.create') }}">Crear Nueva Consulta</a>
                        <button class="btn btn-danger" type="button" data-bs-target="#modal-1" data-bs-toggle="modal"
                            style="margin-right: 21px;">Eliminar</button>
                    </div>
                </div>
            </div>

            <!-- Tabla de consultas -->
            <div class="table-responsive text-center border rounded mt-2" style="background: #ffffff;">
                <form id="delete-form" method="POST" action="{{ route('consulta.eliminar') }}">
                    @csrf
                    <table class="table table-striped-columns table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 20%;">Nombre Consulta</th>
                                <th style="width: 20%;">Detalle</th>
                                <th style="width: 20%;">Fecha</th>
                                <th>Selecciona</th>
                                <th>Estado Consulta</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($consultas as $consulta)
                                <tr>
                                    <td>{{ $consulta->nombre_consulta }}</td>
                                    <td style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $consulta->detalle }}</td>
                                    <td>{{ $consulta->fecha }}</td>
                                    <td class="d-flex justify-content-center" style="padding-top: 16px;">
                                        <input type="checkbox" name="ids[]" value="{{ $consulta->id }}">
                                    </td>
                                    <td class="align-items-center align-content-center">
                                        @if ($consulta->respuestas->isEmpty())
                                            <button class="btn btn-secondary" type="button" disabled>Sin
                                                Respuesta</button>
                                        @else
                                            @php
                                                $respuesta = $consulta->respuestas->first();
                                            @endphp
                                            @if ($respuesta->visto ?? false)
                                                <a href="{{ route('respuesta.show', ['id' => $respuesta->id]) }}"
                                                    class="btn btn-success">Visto</a>
                                            @else
                                                <a href="{{ route('respuesta.show', ['id' => $respuesta->id]) }}"
                                                    class="btn btn-warning">Pendiente</a>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </form>
            </div>
        </div>
    </header>

    <!-- Script para enviar el formulario de eliminación -->
    <script>
        document.getElementById('delete-button').addEventListener('click', function() {
            // Recoger los IDs de las consultas seleccionadas
            let selectedIds = [];
            document.querySelectorAll('input[name="ids[]"]:checked').forEach(function(checkbox) {
                selectedIds.push(checkbox.value);
            });

            if (selectedIds.length > 0) {
                // Enviar la solicitud de eliminación al backend usando AJAX
                fetch('{{ route('consulta.eliminar') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content')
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
    </script>

</x-app-layout>
