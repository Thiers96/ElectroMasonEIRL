<x-app-layout>
    <x-slot name="title">Gestión de Proyectos</x-slot>
    <header class="bg-primary masthead">
        <div class="container">
            <h1 class="text-center bg-white border rounded shadow-lg p-3">Historial de Proyectos</h1>


            <!-- Sección de Búsqueda -->
            <div class="container my-2">
                <form method="GET" action="{{ route('gestion_proyectos_user') }}">
                    <div class="row" style="background: rgba(255,255,255,0.46);border-radius: 12px;">
                        <div class="col">
                            <input class="border rounded" type="search" name="search"
                                placeholder="Nombre del Proyecto" style="width: 200px;" value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit"
                                style="margin-left: 8px;background: #3e8ce4;">
                                Buscar
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Tabla de Proyectos -->
            <div class="table-responsive text-center border rounded" style="background: #ffffff;border-radius: 5px;">
                <table class="table table-striped-columns table-bordered">
                    <thead>
                        <tr>
                            <th class="align-middle">Nombre Proyecto</th>
                            <th class="align-middle">Detalle</th>
                            <th class="align-middle">Contacto</th>
                            <th class="align-middle">Fecha de Inicio de Proyecto</th>
                            <th class="align-middle">Fecha de Termino de Proyecto</th>
                            <th class="align-middle">Fase</th>
                            <th class="align-middle">Ciudad</th>
                            <th class="align-middle">Observaciones</th>
                            <th class="align-middle">Última Actualización</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($proyectos as $proyecto)
                            <tr>
                                <td class="align-middle">{{ $proyecto->nombre_proyecto }}</td>
                                <td class="align-middle">{{ $proyecto->detalle }}</td>
                                <td class="align-middle">{{ $proyecto->cliente->name }}</td>
                                <td class="align-middle">
                                    {{ \Carbon\Carbon::parse($proyecto->fecha_ini)->format('d/m/Y') }}</td>
                                <td class="align-middle">
                                    {{ \Carbon\Carbon::parse($proyecto->fecha_fin)->format('d/m/Y') }}</td>
                                <td class="align-middle">{{ $proyecto->fase->nombre ?? 'Sin definir' }}</td>
                                <td class="align-middle">{{ $proyecto->ciudad->nombre ?? 'Sin definir' }}</td>
                                <td class="align-middle">{{ $proyecto->observaciones }}</td>
                                <td class="align-middle">
                                    {{ \Carbon\Carbon::parse($proyecto->updated_at)->format('d/m/Y') }}</td>
                                <td class="align-middle">
                                    <a href="{{ route('proyectos.ver_cliente', ['id' => $proyecto->id]) }}"
                                        class="btn btn-info">Ver Proyecto</a>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </header>
</x-app-layout>
