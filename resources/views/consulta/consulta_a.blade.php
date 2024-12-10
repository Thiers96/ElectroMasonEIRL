<x-app-layout>
    <x-slot name="title">Consultas</x-slot>
    <header class="bg-primary masthead">
        <div class="container mt-5">
            <h1 class="text-center bg-white border rounded shadow-lg p-3">Consultas</h1>

            <div class="table-responsive border rounded" style="background: #ffffff; margin-bottom: 16px;">
                <table class="table table-striped-columns table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 25%;">Asunto de la Consulta</th>
                            <th style="width: 25%;">Nombre del Interesado</th>
                            <th style="width: 25%;">Empresa</th>
                            <th style="width: 25%;">Fecha de la Consulta</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <input type="text" name="nombre_consulta" value="{{ $consulta->nombre_consulta }}"
                                    class="form-control" readonly>
                            </td>
                            <td>
                                <input type="text" name="nombre_interesado" value="{{ $consulta->user->name }}"
                                    class="form-control" readonly>
                            </td>
                            <td>
                                <input type="text" name="nombre_empresa"
                                    value="{{ $consulta->user->empresa ?? 'No asignada' }}" class="form-control"
                                    readonly>
                            </td>
                            <td>
                                <input type="text" name="fecha"
                                    value="{{ \Carbon\Carbon::parse($consulta->fecha)->format('d/m/Y') }}"
                                    class="form-control" readonly>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4">
                                <label for="detalle_consulta" class="form-label"><strong>Detalle de la
                                        Consulta</strong></label>
                                <textarea name="detalle_consulta" class="form-control" style="width: 100%; height: 150px;" readonly>{{ $consulta->detalle }}</textarea>
                            </td>
                        </tr>
                        @if ($consulta->adjunto)
                            <tr>
                                <td colspan="4">
                                    <label for="archivos_adjuntos" class="form-label"><strong>Archivos
                                            Adjuntos</strong></label>
                                    <div id="archivos_adjuntos" class="border rounded"
                                        style="width: 100%; padding: 16px;">
                                        <div class="row">
                                            @foreach (json_decode($consulta->adjunto) as $adjunto)
                                                <div class="col-12 mb-2">
                                                    @php
                                                        $fileExtension = pathinfo($adjunto, PATHINFO_EXTENSION);
                                                    @endphp

                                                    @if (in_array($fileExtension, ['jpg', 'jpeg', 'png']))
                                                        <img src="{{ Storage::url($adjunto) }}"
                                                            class="img-fluid border rounded mb-2" alt="Vista previa">
                                                    @elseif ($fileExtension == 'pdf')
                                                        <iframe src="{{ Storage::url($adjunto) }}" width="100%"
                                                            height="500px" class="mb-2 border rounded"></iframe>
                                                        <a href="{{ Storage::url($adjunto) }}" target="_blank"
                                                            class="btn btn-link">Abrir PDF en otra ventana</a>
                                                    @else
                                                        <a href="{{ Storage::url($adjunto) }}" target="_blank"
                                                            class="btn btn-secondary">
                                                            Ver Archivo Adjunto
                                                        </a>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>


            <!-- Cotización Adjunta -->
            @if ($consulta->cotizacion_id && optional($consulta->cotizacion)->adjunto)
                <div class="container mt-4">
                    <h5>Cotización Adjunta:</h5>
                    @if (pathinfo($consulta->cotizacion->adjunto, PATHINFO_EXTENSION) == 'pdf')
                        <iframe src="{{ Storage::url($consulta->cotizacion->adjunto) }}" width="100%" height="500px"
                            class="mb-2 border rounded"></iframe>
                        <a href="{{ Storage::url($consulta->cotizacion->adjunto) }}" target="_blank"
                            class="btn btn-link">Abrir PDF en otra ventana</a>
                    @else
                        <a href="{{ Storage::url($consulta->cotizacion->adjunto) }}" target="_blank"
                            class="btn btn-secondary">
                            Ver Archivo Adjunto
                        </a>
                    @endif
                </div>
            @endif

            <!-- Responder Consulta -->
            <div class="row mt-3">
                <div class="col-1 invisible"></div>
                <div class="col text-center p-3"
                    style="background: #ffffff; border: solid 1px #212529; border-radius: 5px;">
                    <h3>Responder consulta</h3>
                    <div class="d-flex justify-content-center mt-3">
                        <a class="btn btn-primary mx-2" href="{{ route('cotizaciones.create') }}">Crear Cotizacion</a>
                        <button class="btn btn-primary mx-2" data-bs-toggle="modal" data-bs-target="#modal-1">Adjuntar
                            Cotizacion</button>
                        <button class="btn btn-primary mx-2" data-bs-toggle="modal"
                            data-bs-target="#modal-2">Enviar</button>
                    </div>
                    <div class="text-start mt-3" style="width: 90%; margin: 0 auto;">
                        <label for="detalle_respuesta" style="font-weight: bold;">Detalle para la respuesta:</label>
                        <textarea class="form-control-lg mt-2" id="detalle_respuesta" placeholder="Mensaje de respuesta" style="width: 100%;"
                            required></textarea>
                    </div>
                </div>
                <div class="col-1 invisible"></div>
            </div>
        </div>

        <!-- Modal Seleccionar Cotización -->
        <div class="modal fade" id="modal-1" tabindex="-1" aria-labelledby="modal-1-label" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <!-- Formulario para seleccionar la cotización temporalmente -->
                    <form id="form-seleccionar-cotizacion-temporal">
                        @csrf
                        <!-- Enviar el user_id y consulta_id ocultos -->
                        <input type="hidden" name="user_id" value="{{ $consulta->user_id }}">
                        <input type="hidden" name="consulta_id" value="{{ $consulta->id }}">

                        <div class="modal-header">
                            <h4 class="modal-title" id="modal-1-label">Seleccione la cotización</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="table-responsive text-center border rounded border-4 border-dark">
                                <table class="table table-striped-columns table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Nombre Cotización</th>
                                            <th>Detalle</th>
                                            <th>Nombre Cliente</th>
                                            <th>Fecha</th>
                                            <th>Vista Previa PDF</th>
                                            <th>Seleccione</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($cotizaciones as $cotizacion)
                                            <tr>
                                                <td>{{ $cotizacion->nombre_cotizacion }}</td>
                                                <td>{{ $cotizacion->detalle }}</td>
                                                <td>{{ $cotizacion->user?->name ?? 'No asignado' }}</td>
                                                <td>{{ \Carbon\Carbon::parse($cotizacion->fecha)->format('d/m/Y') }}
                                                </td>
                                                <td>
                                                    @if ($cotizacion->adjunto && pathinfo($cotizacion->adjunto, PATHINFO_EXTENSION) == 'pdf')
                                                        <iframe src="{{ Storage::url($cotizacion->adjunto) }}"
                                                            width="100%" height="150px"
                                                            class="mb-1 border rounded"></iframe>
                                                        <a href="{{ Storage::url($cotizacion->adjunto) }}"
                                                            target="_blank" class="btn btn-link"
                                                            style="color: rgb(0, 0, 0);">Abrir PDF</a>
                                                    @else
                                                        No disponible
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <input type="radio" name="cotizacion_id_temporal"
                                                        value="{{ $cotizacion->id }}">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Volver</button>
                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal"
                                id="seleccionar-cotizacion">Aceptar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Confirmación de Envío -->
        <div class="modal fade" id="modal-2" tabindex="-1" aria-labelledby="modal-2-label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title" id="modal-2-label">¿Estás seguro que quieres enviar la respuesta?</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Contenedor para mensajes de error -->
                        <div id="errorMessages" class="alert alert-danger d-none" role="alert">
                            <ul id="errorList"></ul>
                        </div>
                        <p class="text-center">Asegúrate que todos los datos sean correctos antes de enviar la
                            respuesta.</p>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <form action="{{ route('respuesta.store', $consulta->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="nombre_respuesta"
                                value="Respuesta ({{ $consulta->nombre_consulta }})">
                            <input type="hidden" name="detalle" id="detalle_respuesta_final">
                            <input type="hidden" name="fecha" value="{{ now()->format('Y-m-d') }}">
                            <input type="hidden" name="user_id" value="{{ $consulta->user_id }}">
                            <input type="hidden" name="consulta_id" value="{{ $consulta->id }}">
                            <input type="hidden" name="cotizacion_id" id="cotizacion_id_final">
                            <button type="button" id="validar-y-enviar" class="btn btn-primary">Aceptar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Elementos clave
            const aceptarButton = document.getElementById('validar-y-enviar');
            const seleccionarCotizacionButton = document.getElementById('seleccionar-cotizacion');
            const cotizacionRadios = document.querySelectorAll('input[name="cotizacion_id_temporal"]');
            const cotizacionIdFinalInput = document.getElementById('cotizacion_id_final');
            const detalleRespuestaInput = document.getElementById('detalle_respuesta');
            const detalleRespuestaFinalInput = document.getElementById('detalle_respuesta_final');
            const errorMessagesContainer = document.getElementById('errorMessages');
            const errorList = document.getElementById('errorList');

            // Flag para evitar múltiples avisos de cotización
            let avisoCotizacionMostrado = false;

            /**
             * Actualizar cotizacion_id_final cuando se selecciona una cotización en el modal
             */
            seleccionarCotizacionButton?.addEventListener('click', function() {
                let seleccionada = null;
                // Buscar la cotización seleccionada
                cotizacionRadios.forEach((radio) => {
                    if (radio.checked) {
                        seleccionada = radio.value;
                    }
                });

                // Asignar el valor al campo oculto del formulario principal
                if (cotizacionIdFinalInput) {
                    cotizacionIdFinalInput.value = seleccionada || ''; // Si no se seleccionó, dejar vacío
                    avisoCotizacionMostrado =
                    false; // Resetear el flag para evitar advertencias posteriores
                }
            });

            /**
             * Validar campos obligatorios y enviar el formulario
             */
            aceptarButton?.addEventListener('click', function(event) {
                // Limpiar mensajes de error previos
                errorMessagesContainer.classList.add('d-none');
                errorList.innerHTML = '';

                // Validar campos obligatorios
                const errores = [];
                const detalleRespuesta = detalleRespuestaInput?.value.trim();

                if (!detalleRespuesta) {
                    errores.push('Debe escribir un mensaje en el detalle de la respuesta.');
                }

                // Mostrar errores obligatorios y detener envío si existen
                if (errores.length > 0) {
                    errores.forEach(error => {
                        const li = document.createElement('li');
                        li.textContent = error;
                        errorList.appendChild(li);
                    });

                    errorMessagesContainer.classList.remove('d-none');
                    return; // Detener envío
                }

                // Avisar sobre la cotización si no se seleccionó
                if (!cotizacionIdFinalInput?.value && !avisoCotizacionMostrado) {
                    const li = document.createElement('li');
                    li.textContent =
                        'No se seleccionó una cotización. Esto es opcional, pero se recomienda hacerlo.';
                    errorList.appendChild(li);

                    errorMessagesContainer.classList.remove('d-none');
                    avisoCotizacionMostrado = true; // Marcar que ya se mostró el aviso
                    return; // Mostrar aviso pero no detener en el segundo intento
                }

                // Si no hay errores, pasar valores al formulario oculto y enviar
                if (detalleRespuestaFinalInput) {
                    detalleRespuestaFinalInput.value = detalleRespuesta;
                }

                // Enviar el formulario manualmente
                const form = document.querySelector(
                    'form[action="{{ route('respuesta.store', $consulta->id) }}"]'
                );
                if (form) {
                    form.submit();
                } else {
                    console.error('Formulario no encontrado.');
                }
            });
        });
    </script>
</x-app-layout>
