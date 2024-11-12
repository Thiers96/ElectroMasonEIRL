<x-app-layout>
    <x-slot name="title">Gestión Consultas</x-slot>
    <header class="bg-primary masthead">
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
        <div class="container">
            <h1 class="text-center bg-white border rounded border-4 border-dark shadow-lg">Historial de Consultas</h1>
        </div>
        <div class="container">
            <div class="row" style="background: rgba(255,255,255,0.46);border-radius: 5px;">
                <div class="col">
                    <input class="border rounded" type="search" placeholder="Nombre de la consulta"
                        style="margin-left: 16px;">
                    <button class="btn btn-primary" type="button"
                        style="background: #3e8ce4;margin-left: 19px;">Buscar</button>
                </div>
                <div class="col text-end">
                    <a class="btn btn-primary" role="button" style="margin-right: 36px;background: rgb(62,140,228);"
                        href="{{ route('consultas.create') }}">Crear Nueva Consulta</a>
                    <button class="btn btn-danger" type="button" data-bs-target="#modal-1" data-bs-toggle="modal"
                        style="margin-right: 21px;">Eliminar</button>
                </div>
            </div>
        </div>
        <div class="container" style="margin-top: 12px;">
            <div class="table-responsive text-center border rounded border-4 border-dark" style="background: #ffffff;">
                <form id="delete-form" method="POST" action="{{ route('consultas.eliminar') }}">
                    @csrf
                    <table class="table table-striped-columns table-bordered">
                        <thead class="border rounded border-2 border-dark">
                            <tr>
                                <th>Nombre Consulta</th>
                                <th>Detalle</th>
                                <th>Fecha</th>
                                <th>Selecciona</th>
                                <th>Estado Consulta</th>
                            </tr>
                        </thead>
                        <tbody class="border rounded border-2 border-dark">
                            @foreach ($consultas as $consulta)
                                <tr>
                                    <td>{{ $consulta->nombre_consulta }}</td>
                                    <td>{{ $consulta->detalle }}</td>
                                    <td>{{ $consulta->fecha }}</td>
                                    <td class="d-flex justify-content-center" style="padding-top: 16px;">
                                        <input type="checkbox" name="ids[]" value="{{ $consulta->id }}">
                                    </td>
                                    <td class="align-items-center align-content-center">
                                        @if ($consulta->estado == 'Pendiente')
                                            <button class="btn btn-primary disabled" type="button"
                                                style="background: rgba(76,24,188,0.61);"
                                                disabled="">Pendiente</button>
                                        @else
                                            <a class="btn btn-primary" role="button"
                                                style="background: rgb(24,188,80);"
                                                href="#">Respondida</a>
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

    <script>
        document.getElementById('delete-button').addEventListener('click', function() {
            document.getElementById('delete-form').submit();
        });
    </script>
</x-app-layout>
