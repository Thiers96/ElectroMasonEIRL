<x-app-layout>
    <x-slot name="title">Respuesta</x-slot>
    <header class="bg-primary masthead">
        <div class="container mt-5">
            <h1 class="text-center bg-white border rounded border-4 border-dark shadow-lg" 
                style="background-color: rgba(255, 255, 255, 0.8); padding: 10px; font-weight: bold;">
                Consulta
            </h1>

            <!-- Tabla de Consultas -->
            <div class="table-responsive text-center border rounded border-5"
                style="background: #ffffff; margin-bottom: 16px;">
                <table class="table table-striped-columns table-hover table-bordered">
                    <thead>
                        <tr class="border rounded">
                            <th class="border rounded border-dark">{{ $consulta->nombre_consulta }}</th>
                            <th class="border rounded border-dark"><strong>{{ $consulta->user->name }}</strong></th>
                            <th class="border rounded border-dark text-end">
                                <strong>{{ \Carbon\Carbon::parse($consulta->fecha)->format('d/m/Y') }}</strong>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center border rounded border-3 border-dark shadow-lg" colspan="3">
                                {{ $consulta->detalle }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Archivos Adjuntos de la Consulta -->
            @if ($consulta->adjunto)
                <div class="container mt-4">
                    <h5 class="p-3 rounded" style="background-color: rgba(255, 255, 255, 0.8);">Archivos Adjuntos de la Consulta:</h5>
                    <div class="row">
                        @foreach (json_decode($consulta->adjunto) as $adjunto)
                            <div class="col-12 mb-2">
                                @php
                                    $fileExtension = pathinfo($adjunto, PATHINFO_EXTENSION);
                                @endphp

                                @if (in_array($fileExtension, ['jpg', 'jpeg', 'png']))
                                    <img src="{{ Storage::url($adjunto) }}" class="img-fluid border rounded mb-2"
                                        alt="Vista previa">
                                @elseif ($fileExtension == 'pdf')
                                    <iframe src="{{ Storage::url($adjunto) }}" width="100%" height="500px"
                                        class="mb-2 border rounded"></iframe>
                                    <a href="{{ Storage::url($adjunto) }}" target="_blank" class="btn btn-link">Abrir
                                        PDF en otra ventana</a>
                                @else
                                    <a href="{{ Storage::url($adjunto) }}" target="_blank" class="btn btn-secondary">
                                        Ver Archivo Adjunto
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Detalle de Respuesta -->
            @if ($respuesta)
                <div class="container mt-4" style="background: #ffffff; border-radius: 10px; padding: 20px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="p-3 rounded" style="background-color: rgba(255, 255, 255, 0.8);">Detalle de la Respuesta:</h5>
                        <strong>{{ \Carbon\Carbon::parse($respuesta->fecha)->format('d/m/Y') }}</strong>
                    </div>
                    <div class="text-center border rounded border-3 border-dark p-3 mt-2">
                        <p>{{ $respuesta->detalle }}</p>
                    </div>
                </div>

                <!-- Archivo Adjunto de la Cotización Asociada -->
                @if ($respuesta->cotizacion && $respuesta->cotizacion->adjunto)
                    <div class="container mt-4">
                        <h5 class="p-3 rounded" style="background-color: rgba(255, 255, 255, 0.8);">Archivo Adjunto de la Cotización Asociada:</h5>
                        @if (pathinfo($respuesta->cotizacion->adjunto, PATHINFO_EXTENSION) == 'pdf')
                            <iframe src="{{ Storage::url($respuesta->cotizacion->adjunto) }}" width="100%" height="500px"
                                class="mb-2 border rounded"></iframe>
                            <a href="{{ Storage::url($respuesta->cotizacion->adjunto) }}" target="_blank"
                                class="btn btn-link">Abrir PDF en otra ventana</a>
                        @else
                            <a href="{{ Storage::url($respuesta->cotizacion->adjunto) }}" target="_blank"
                                class="btn btn-secondary">
                                Ver Archivo Adjunto
                            </a>
                        @endif
                    </div>
                @endif
            @endif
        </div>

        <!-- Mostrar mensaje de éxito -->
        @if (session('success'))
            <div class="alert alert-success text-center mt-3">{{ session('success') }}</div>
        @endif

        <!-- Mostrar mensajes de error -->
        @if ($errors->any())
            <div class="alert alert-danger text-center mt-3">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

    </header>
</x-app-layout>
