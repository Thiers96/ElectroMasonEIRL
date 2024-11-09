<x-app-layout>
    <x-slot name="title">Gestión de Cotizaciones</x-slot>

    <header class="bg-primary masthead">
        <div class="container">
            <h1 class="text-center bg-white border rounded shadow-lg">Historial de Cotizaciones</h1>
        </div>

        <!-- Barra de búsqueda y botones -->
        <div class="container my-3">
            <div class="row" style="background: rgba(255,255,255,0.46); border-radius: 12px;">
                <div class="col">
                    <form method="GET" action="{{ route('gestion_cotizaciones') }}">
                        <input class="border rounded" type="search" name="search" placeholder="Nombre de la Cotización"
                            value="{{ request('search') }}" style="width: 200px;">
                        <button class="btn btn-primary" type="submit">Buscar</button>
                    </form>
                </div>
                <div class="col text-end">
                    <a class="btn btn-primary" href="{{ route('cotizaciones.create')}}">Crear</a>
                    <button class="btn btn-primary" type="button">Editar</button>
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
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>¿Desea eliminar las cotizaciones seleccionadas?</p>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-info" data-bs-dismiss="modal">Cancelar</button>
                        <button class="btn btn-danger">Eliminar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de cotizaciones -->
        <div class="container my-3">
            <div class="table-responsive text-center border rounded" style="background: #ffffff;">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nombre Cotización</th>
                            <th>Detalle</th>
                            <th>Nombre Cliente</th>
                            <th>Fecha</th>
                            <th>Seleccionar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cotizaciones as $cotizacion)
                        <tr>
                            <td>{{ $cotizacion->nombre_cotizacion }}</td>
                            <td>{{ $cotizacion->detalle }}</td>
                            <td>{{ $cotizacion->user->name }}</td> <!-- Asume que hay una relación con el usuario -->
                            <td>{{ $cotizacion->fecha->format('d/m/Y') }}</td>
                            <td><input type="checkbox" name="selected[]" value="{{ $cotizacion->id }}"></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5">No se encontraron cotizaciones.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </header>
</x-app-layout>