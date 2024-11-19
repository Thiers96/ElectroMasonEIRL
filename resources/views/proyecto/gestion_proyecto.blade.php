<x-app-layout>
    <x-slot name="title">Gestión de Proyectos</x-slot>
    <header class="bg-primary masthead">
        <div class="container">
            <h1 class="text-center bg-white border rounded border-4 border-dark shadow-lg">Historial de Proyectos</h1>
        </div>

        <!-- Sección de Búsqueda -->
        <div class="container">
            <form method="GET" action="{{ route('gestion_proyectos_user') }}">
                <div class="row" style="background: rgba(255,255,255,0.46);border-radius: 12px;">
                    <div class="col">
                        <input class="border rounded" type="search" name="search" placeholder="Nombre del Proyecto"
                            style="width: 200px;" value="{{ request('search') }}">
                        <button class="btn btn-primary" type="submit" style="margin-left: 8px;background: #3e8ce4;">
                            Buscar
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Tabla de Proyectos -->
        <div class="container" style="margin-top: 12px;">
            <div class="table-responsive text-center border rounded border-4 border-dark"
                style="background: #ffffff;border-radius: 5px;">
                <table class="table table-striped-columns table-bordered">
                    <thead class="border rounded border-2 border-dark">
                        <tr>
                            <th>Nombre Proyecto</th>
                            <th>Detalle</th>
                            <th>Contacto</th>
                            <th>Fecha de Inicio de Proyecto</th>
                            <th>Fecha de Termino de Proyecto</th>
                            <th>Fase</th>
                            <th>Ciudad</th>
                            <th>Observaciones</th>
                            <th>Última Actualización</th>
                        </tr>
                    </thead>
                    <tbody class="border rounded border-2 border-dark">
                        @foreach ($proyectos as $proyecto)
                            <tr>
                                <td>{{ $proyecto->nombre_proyecto }}</td>
                                <td>{{ $proyecto->detalle }}</td>
                                <td>{{ $proyecto->cliente->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($proyecto->fecha_ini)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($proyecto->fecha_fin)->format('d/m/Y') }}</td>
                                <td>{{ $proyecto->fase->nombre ?? 'Sin definir' }}</td>
                                <td>{{ $proyecto->ciudad->nombre ?? 'Sin definir' }}</td>
                                <td>{{ $proyecto->observaciones }}</td>
                                <td>{{ \Carbon\Carbon::parse($proyecto->updated_at)->format('d/m/Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </header>
</x-app-layout>
