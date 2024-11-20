<x-app-layout>
    <x-slot name="title">Ver Proyecto</x-slot>
    <header class="bg-primary masthead">
        <div class="container">
            <h1 class="text-center bg-white border rounded shadow-lg p-3">Proyecto</h1>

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
                            <td>{{ $proyecto->nombre_proyecto }}</td>
                            <td>{{ $clientes->firstWhere('id', $proyecto->user_id)->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($proyecto->fecha_ini)->format('Y-m-d') }}</td>
                            <td>{{ \Carbon\Carbon::parse($proyecto->fecha_fin)->format('Y-m-d') }}</td>
                            <td>{{ $ciudades->firstWhere('id', $proyecto->ciudad_id)->nombre }}</td>
                            <td>{{ $fases->firstWhere('id', $proyecto->fase_id)->nombre }}</td>
                        </tr>
                        <tr>
                            <td colspan="3">
                                <label for="detalle" class="form-label"><strong>Detalle del Proyecto</strong></label>
                                <textarea id="detalle" class="form-control" style="width: 100%; height: 150px;" readonly>{{ $proyecto->detalle }}</textarea>
                            </td>
                            <td colspan="3">
                                <label for="observaciones" class="form-label"><strong>Observaciones</strong></label>
                                <textarea id="observaciones" class="form-control" style="width: 100%; height: 150px;" readonly>{{ $proyecto->observaciones }}</textarea>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Vista Previa del PDF adjunto de la cotización -->
            <div class="container my-4">
                <div class="border rounded p-3" style="background: #ffffff;">
                    <h5 class="text-center">Vista Previa de la Cotización Adjunta</h5>
                    @if ($proyecto->cotizacion && $proyecto->cotizacion->adjunto && Storage::disk('public')->exists($proyecto->cotizacion->adjunto))
                        @php
                            $urlAdjunto = Storage::url($proyecto->cotizacion->adjunto);
                        @endphp
                        <iframe src="{{ $urlAdjunto }}" width="100%" height="400px" class="mb-1 border rounded"></iframe>
                        <div class="text-center">
                            <a href="{{ $urlAdjunto }}" target="_blank" class="btn btn-link" style="color: rgb(0, 0, 0);">Abrir PDF en otra pestaña</a>
                        </div>
                    @else
                        <p class="text-center">No hay cotización adjunta disponible para este proyecto.</p>
                    @endif
                </div>
            </div>

            <!-- Vista Previa de los Archivos Adjuntos -->
            <div class="container my-4">
                <div class="border rounded p-3" style="background: #ffffff;">
                    <h5 class="text-center">Vista Previa de los Archivos Adjuntos</h5>
                    @if ($proyecto->adjunto && count(json_decode($proyecto->adjunto)) > 0)
                        <div class="row">
                            @foreach (json_decode($proyecto->adjunto) as $index => $adjunto)
                                @if (Storage::disk('public')->exists($adjunto))
                                    <div class="col-md-4 mb-3 position-relative">
                                        @if (pathinfo($adjunto, PATHINFO_EXTENSION) == 'pdf')
                                            <iframe src="{{ Storage::url($adjunto) }}" width="100%" height="200px" class="mb-1 border rounded"></iframe>
                                            <div class="text-center">
                                                <a href="{{ Storage::url($adjunto) }}" target="_blank" class="btn btn-link" style="color: rgb(0, 0, 0);">Abrir PDF en otra pestaña</a>
                                            </div>
                                        @else
                                            <img src="{{ Storage::url($adjunto) }}" class="img-fluid mb-1 border rounded" alt="Adjunto">
                                            <div class="text-center">
                                                <a href="{{ Storage::url($adjunto) }}" target="_blank" class="btn btn-link" style="color: rgb(0, 0, 0);">Ver Imagen Completa</a>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <p class="text-center">No hay archivos adjuntos disponibles para este proyecto.</p>
                    @endif
                </div>
            </div>

            <!-- Botón Volver -->
            <div class="d-flex justify-content-end mt-4">
                <a href="{{ route('gestion_proyectos_user') }}" class="btn btn-secondary">Volver</a>
            </div>
        </div>
    </header>
</x-app-layout>
