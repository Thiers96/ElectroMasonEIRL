<x-app-layout>
    <x-slot name="title">Gestión de Proyectos</x-slot>
    <header class="bg-primary masthead">
        <div class="modal fade" role="dialog" tabindex="-1" id="modal-1">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Atención</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-lg-flex justify-content-lg-center">
                        <p>¿Desea eliminar los Proyectos seleccionados?</p>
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
            <h1 class="text-center bg-white border rounded border-4 border-dark shadow-lg">Historial de Proyectos</h1>
        </div>
        <div class="container">
            <div class="row" style="background: rgba(255,255,255,0.46);border-radius: 12px;">
                <div class="col">
                    <input class="border rounded" type="search" placeholder="Nombre del Proyecto"
                        style="width: 200px;">
                    <button class="btn btn-primary" type="button"
                        style="margin-left: 8px;background: #3e8ce4;">Buscar</button>
                </div>
                <div class="col text-end">
                    <button class="btn btn-primary" type="button"
                        style="background: rgb(62,140,228);margin-right: 19px;">Editar</button>
                    <button class="btn btn-danger" type="button" data-bs-toggle="modal"
                        data-bs-target="#modal-1">Eliminar</button>
                </div>
            </div>
        </div>
        <div class="container" style="margin-top: 12px;">
            <div class="table-responsive text-center border rounded border-4 border-dark"
                style="background: #ffffff;border-radius: 5px;">
                <form id="delete-form" method="POST" action="{{ route('proyectos.eliminar') }}">
                    @csrf
                    <table class="table table-striped-columns table-bordered">
                        <thead class="border rounded border-2 border-dark">
                            <tr>
                                <th>Nombre Proyecto</th>
                                <th>Detalle</th>
                                <th>Empresa</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Selecciona</th>
                            </tr>
                        </thead>
                        <tbody class="border rounded border-2 border-dark">
                            @foreach ($proyectos as $proyecto)
                                <tr>
                                    <td>{{ $proyecto->nombre_proyecto }}</td>
                                    <td>{{ $proyecto->detalle }}</td>
                                    <td>{{ $proyecto->empresa }}</td>
                                    <td>{{ $proyecto->fecha }}</td>
                                    <td>
                                        @if ($proyecto->estado == 'Finalizado')
                                            <a class="btn btn-primary" role="button">Finalizado</a>
                                        @else
                                            <a class="btn btn-secondary" role="button">En proceso</a>
                                        @endif
                                    </td>
                                    <td class="d-flex justify-content-center" style="padding-top: 16px;"><input
                                            type="checkbox" name="ids[]" value="{{ $proyecto->id }}"></td>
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
