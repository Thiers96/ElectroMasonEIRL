<x-app-layout>
    <x-slot name="title">Editar Proyecto</x-slot>
    <header class="bg-primary masthead">
        <div class="container">
            <h1 class="text-center bg-white border rounded shadow-lg p-3">Proyecto</h1>

            <form id="form-editar-proyecto" action="{{ route('proyectos.update', $proyecto->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="table-responsive border rounded" style="background: #ffffff;">
                    <table class="table table-striped-columns table-bordered">
                        <thead>
                            <tr>
                                <th>Nombre Proyecto</th>
                                <th>Nombre Cliente</th>
                                <th>Fecha Inicio Proyecto</th>
                                <th>Fecha Término Proyecto</th>
                                <th>Ciudad</th>
                                <th>Fase del Proyecto</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <input type="text" name="nombre_proyecto"
                                        value="{{ $proyecto->nombre_proyecto }}" placeholder="Ingrese nombre"
                                        class="form-control" required>
                                </td>
                                <td>
                                    <select name="cliente_id" id="select-cliente" class="form-control" required>
                                        <option value="" disabled>Seleccione un cliente</option>
                                        @foreach ($clientes as $cliente)
                                            <option value="{{ $cliente->id }}"
                                                {{ $proyecto->user_id == $cliente->id ? 'selected' : '' }}>
                                                {{ $cliente->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="date" name="fecha_ini"
                                        value="{{ \Carbon\Carbon::parse($proyecto->fecha_ini)->format('Y-m-d') }}"
                                        class="form-control" required>
                                </td>
                                <td>
                                    <input type="date" name="fecha_fin"
                                        value="{{ \Carbon\Carbon::parse($proyecto->fecha_fin)->format('Y-m-d') }}"
                                        class="form-control" required>
                                </td>
                                <td>
                                    <select name="ciudad_id" id="ciudad" class="form-control" required>
                                        <option value="" disabled>Seleccione una ciudad</option>
                                        @foreach ($ciudades as $ciudad)
                                            <option value="{{ $ciudad->id }}"
                                                {{ $proyecto->ciudad_id == $ciudad->id ? 'selected' : '' }}>
                                                {{ $ciudad->nombre }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select name="fase_id" id="fase" class="form-control" required>
                                        <option value="" disabled>Seleccione una fase</option>
                                        @foreach ($fases as $fase)
                                            <option value="{{ $fase->id }}"
                                                {{ $proyecto->fase_id == $fase->id ? 'selected' : '' }}>
                                                {{ $fase->nombre }}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3">
                                    <label for="detalle" class="form-label"><strong>Detalle del
                                            Proyecto</strong></label>
                                    <textarea name="detalle" id="detalle" placeholder="Ingrese los detalles" class="form-control"
                                        style="width: 100%; height: 150px;" required>{{ $proyecto->detalle }}</textarea>
                                </td>
                                <td colspan="3">
                                    <label for="observaciones" class="form-label"><strong>Observaciones</strong></label>
                                    <textarea name="observaciones" id="observaciones" placeholder="Ingrese observaciones" class="form-control"
                                        style="width: 100%; height: 150px;">{{ $proyecto->observaciones }}</textarea>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Vista Previa del PDF adjunto de la cotización -->
                <div class="container my-4">
                    <div class="border rounded p-3" style="background: #ffffff;">
                        <h5 class="text-center">Vista Previa de la Cotización Adjunta</h5>
                        @if (
                            $proyecto->cotizacion &&
                                $proyecto->cotizacion->adjunto &&
                                pathinfo($proyecto->cotizacion->adjunto, PATHINFO_EXTENSION) == 'pdf')
                            @php
                                // Obtener la URL del archivo almacenado
                                $urlAdjunto = Storage::disk('public')->exists($proyecto->cotizacion->adjunto)
                                    ? Storage::url($proyecto->cotizacion->adjunto)
                                    : null;
                            @endphp

                            @if ($urlAdjunto)
                                <iframe src="{{ $urlAdjunto }}" width="100%" height="400px"
                                    class="mb-1 border rounded"></iframe>
                                <div class="text-center">
                                    <a href="{{ $urlAdjunto }}" target="_blank" class="btn btn-link"
                                        style="color: rgb(0, 0, 0);">Abrir PDF en otra pestaña</a>
                                </div>
                            @else
                                <p class="text-center">No se pudo cargar la cotización adjunta. Verifique si el archivo
                                    está disponible.</p>
                            @endif
                        @else
                            <p class="text-center">No hay cotización adjunta disponible para este proyecto.</p>
                        @endif
                    </div>
                </div>

            </form>
        </div>
    </header>
</x-app-layout>
