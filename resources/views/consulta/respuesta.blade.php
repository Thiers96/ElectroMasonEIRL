<x-app-layout>
    <x-slot name="title">Respuesta</x-slot>
    <header class="bg-primary masthead">
        <div class="container mt-5">
            <h1 class="text-center bg-white border rounded shadow-lg p-3">
                Consulta
            </h1>

            <!-- Tabla de Consultas -->
            <div class="table-responsive border rounded" style="background: #ffffff; margin-bottom: 16px;">
                <table class="table table-striped-columns table-bordered">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 20%; text-align: left;">Nombre de la Consulta</th>
                            <th style="width: 20%; text-align: left;">Usuario</th>
                            <th style="width: 20%; text-align: left;">Fecha de Consulta</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $consulta->nombre_consulta }}</td>
                            <td>{{ $consulta->user->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($consulta->fecha)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <td colspan="3">
                                <div class="p-3">
                                    <label for="detalle" class="form-label"><strong>Detalle de la
                                            Consulta</strong></label>
                                    <div class="border rounded p-3" style="background-color: #f8f9fa;">
                                        {{ $consulta->detalle }}
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @if ($consulta->adjunto)
                            <tr>
                                <td colspan="3">
                                    <div class="p-2">
                                        <label for="adjuntos" class="form-label"><strong>Archivos Adjuntos de la
                                                Consulta</strong></label>
                                        <div class="border rounded p-3" style="background-color: #f8f9fa;">
                                            <div class="row">
                                                @foreach (json_decode($consulta->adjunto) as $adjunto)
                                                    <div class="col-12 mb-1">
                                                        @php
                                                            $fileExtension = pathinfo($adjunto, PATHINFO_EXTENSION);
                                                        @endphp

                                                        @if (in_array($fileExtension, ['jpg', 'jpeg', 'png']))
                                                            <img src="{{ Storage::url($adjunto) }}"
                                                                class="img-fluid border rounded mb-1"
                                                                alt="Vista previa">
                                                        @elseif ($fileExtension == 'pdf')
                                                            <iframe src="{{ Storage::url($adjunto) }}" width="100%"
                                                                height="500px" class="mb-1 border rounded"></iframe>
                                                            <div class="text-center">
                                                                <a href="{{ Storage::url($adjunto) }}" target="_blank"
                                                                    class="btn btn-link" style="color: black;">Abrir PDF
                                                                    en otra pestaña</a>
                                                            </div>
                                                        @else
                                                            <a href="{{ Storage::url($adjunto) }}" target="_blank"
                                                                class="btn btn-secondary" style="color: black;">
                                                                Ver Archivo Adjunto
                                                            </a>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Detalle de Respuesta -->
            @if ($respuesta)
                <div class="table-responsive border rounded" style="background: #ffffff; margin-bottom: 16px;">
                    <table class="table table-striped-columns table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 70%; text-align: left;">Detalle de la Respuesta</th>
                                <th style="width: 30%; text-align: left;">Fecha de Respuesta</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="p-3" style="background-color: #f8f9fa;">
                                        {{ $respuesta->detalle }}
                                    </div>
                                </td>
                                <td>
                                    <div class="p-3" style="background-color: #f8f9fa;">
                                        {{ \Carbon\Carbon::parse($respuesta->fecha)->format('d/m/Y') }}
                                    </div>
                                </td>
                            </tr>
                            @if (
                                $respuesta->cotizacion &&
                                    $respuesta->cotizacion->adjunto &&
                                    pathinfo($respuesta->cotizacion->adjunto, PATHINFO_EXTENSION) == 'pdf')
                                <tr>
                                    <td colspan="2">
                                        <div class="p-2">
                                            <label for="cotizacion-adjunta" class="form-label"><strong>Archivo Adjunto
                                                    de
                                                    la Cotización Asociada</strong></label>
                                            <div class="border rounded p-3" style="background-color: #f8f9fa;">
                                                <iframe src="{{ Storage::url($respuesta->cotizacion->adjunto) }}"
                                                    width="100%" height="400px" class="mb-2 border rounded"></iframe>
                                                <div class="text-center">
                                                    <a href="{{ Storage::url($respuesta->cotizacion->adjunto) }}"
                                                        target="_blank" class="btn btn-link" style="color: black;">Abrir
                                                        PDF
                                                        en otra pestaña</a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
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
