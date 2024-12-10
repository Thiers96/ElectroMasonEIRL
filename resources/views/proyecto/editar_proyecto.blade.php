<x-app-layout>
    <x-slot name="title">Editar Proyecto</x-slot>
    <header class="bg-primary masthead">
        <div class="container">
            <h1 class="text-center bg-white border rounded shadow-lg p-3">Proyecto</h1>

            <form id="form-editar-proyecto" action="{{ route('proyectos.update', $proyecto->id) }}" method="POST"
                enctype="multipart/form-data" onsubmit="return handleFormSubmit(event);">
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
                                        <!-- Usuarios -->
                                        <optgroup label="Usuarios">
                                            @foreach ($clientes as $cliente)
                                                @if (!$cliente->empresa)
                                                    <option value="{{ $cliente->id }}"
                                                        {{ $proyecto->user_id == $cliente->id ? 'selected' : '' }}>
                                                        {{ $cliente->name }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        </optgroup>
                                        <!-- Empresas -->
                                        <optgroup label="Empresas">
                                            @foreach ($clientes as $cliente)
                                                @if ($cliente->empresa)
                                                    <option value="{{ $cliente->id }}"
                                                        {{ $proyecto->user_id == $cliente->id ? 'selected' : '' }}>
                                                        {{ $cliente->empresa }} ({{ $cliente->name }})
                                                    </option>
                                                @endif
                                            @endforeach
                                        </optgroup>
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
                                    <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal"
                                        data-bs-target="#addObservationModal">Agregar Observación</button>
                                    <textarea name="nueva_observacion" id="nueva_observacion" placeholder="Ingrese una nueva observación"
                                        class="form-control" style="width: 100%; height: 70px;"></textarea>
                                    <label for="observaciones_existentes" class="form-label mt-3"><strong>Observaciones
                                            Existentes</strong></label>
                                    <textarea name="observaciones" id="observaciones_existentes" class="form-control" style="width: 100%; height: 150px;"
                                        readonly>{{ $proyecto->observaciones }}</textarea>


                                </td>
                            </tr>
                            <tr>
                                <td colspan="6">
                                    <label for="adjuntos" class="form-label"><strong>Archivos Adjuntos</strong></label>
                                    <input type="file" name="adjuntos[]" id="adjuntos" class="form-control"
                                        multiple>
                                    <small class="text-muted">Puede adjuntar múltiples archivos.</small>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <!-- Botones de Cancelar y Guardar Cambios -->
                    <div class="d-flex justify-content-between m-4">
                        <!-- Botón Cancelar -->
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                            data-bs-target="#cancelModal">
                            Cancelar
                        </button>

                        <!-- Botón Guardar Cambios -->
                        <button type="button" class="btn btn-success" data-bs-toggle="modal"
                            data-bs-target="#saveModal" id="saveChangesButton">
                            Guardar Cambios
                        </button>
                    </div>
                </div>



                <!-- Vista Previa del PDF adjunto de la cotización -->
                <div class="container my-4">
                    <div class="border rounded p-3" style="background: #ffffff;">
                        <h5 class="text-center">Vista Previa de la Cotización Adjunta</h5>
                        @if (
                            $proyecto->cotizacion &&
                                $proyecto->cotizacion->adjunto &&
                                Storage::disk('public')->exists($proyecto->cotizacion->adjunto))
                            @php
                                $urlAdjunto = Storage::url($proyecto->cotizacion->adjunto);
                            @endphp
                            <iframe src="{{ $urlAdjunto }}" width="100%" height="400px"
                                class="mb-1 border rounded"></iframe>
                            <div class="text-center">
                                <a href="{{ $urlAdjunto }}" target="_blank" class="btn btn-link"
                                    style="color: rgb(0, 0, 0);">Abrir PDF en otra pestaña</a>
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
                                                <iframe src="{{ Storage::url($adjunto) }}" width="100%"
                                                    height="200px" class="mb-1 border rounded"></iframe>
                                                <div class="text-center">
                                                    <a href="{{ Storage::url($adjunto) }}" target="_blank"
                                                        class="btn btn-link" style="color: rgb(0, 0, 0);">Abrir PDF en
                                                        otra pestaña</a>
                                                </div>
                                            @else
                                                <img src="{{ Storage::url($adjunto) }}"
                                                    class="img-fluid mb-1 border rounded" alt="Adjunto">
                                                <div class="text-center">
                                                    <a href="{{ Storage::url($adjunto) }}" target="_blank"
                                                        class="btn btn-link" style="color: rgb(0, 0, 0);">Ver Imagen
                                                        Completa</a>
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
            </form>

            <!-- Modal de Confirmación de Agregar Observación -->
            <div class="modal fade" id="addObservationModal" tabindex="-1"
                aria-labelledby="addObservationModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addObservationModalLabel">Confirmar Agregar Observación</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <!-- Contenedor de mensajes de error -->
                            <div id="errorObservationMessage" class="alert alert-danger d-none" role="alert">
                                <p>El campo de observación no puede estar vacío.</p>
                            </div>
                            ¿Estás seguro de que deseas agregar esta nueva observación?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                            <button type="button" class="btn btn-primary"
                                onclick="validarYConfirmarObservacion()">Sí, Agregar</button>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Modal de Confirmación de Guardado -->
            <div class="modal fade" id="saveModal" tabindex="-1" aria-labelledby="saveModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="saveModalLabel">Confirmar Guardado</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            ¿Estás seguro de que deseas guardar los cambios realizados en el proyecto?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                            <button type="button" class="btn btn-success"
                                onclick="document.getElementById('form-editar-proyecto').submit();">Sí,
                                Guardar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de Confirmación de Cancelación -->
            <div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="cancelModalLabel">Confirmar Cancelación</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            ¿Estás seguro de que deseas cancelar la edición del proyecto? Los cambios no guardados se
                            perderán.
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                            <a href="{{ route('gestion_proyectos') }}" class="btn btn-danger">Sí, Cancelar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fechaInicio = document.querySelector('input[name="fecha_ini"]');
            const fechaTermino = document.querySelector('input[name="fecha_fin"]');

            // Configurar las restricciones iniciales si ambos campos tienen valores
            if (fechaInicio.value && fechaTermino.value) {
                // Ajustar las restricciones iniciales
                fechaTermino.setAttribute('min', fechaInicio.value);
                fechaInicio.setAttribute('max', fechaTermino.value);
            }

            // Actualizar las restricciones dinámicamente al cambiar la fecha de inicio
            fechaInicio.addEventListener('change', function() {
                if (fechaInicio.value) {
                    fechaTermino.setAttribute('min', fechaInicio.value);

                    // Validar si la fecha de término está fuera del rango
                    if (fechaTermino.value && fechaTermino.value < fechaInicio.value) {
                        fechaTermino.value = ''; // Resetear el campo
                        alert('La fecha de término no puede ser anterior a la fecha de inicio.');
                    }
                }
            });

            // Actualizar las restricciones dinámicamente al cambiar la fecha de término
            fechaTermino.addEventListener('change', function() {
                if (fechaTermino.value) {
                    fechaInicio.setAttribute('max', fechaTermino.value);

                    // Validar si la fecha de inicio está fuera del rango
                    if (fechaInicio.value && fechaInicio.value > fechaTermino.value) {
                        fechaInicio.value = ''; // Resetear el campo
                        alert('La fecha de inicio no puede ser posterior a la fecha de término.');
                    }
                }
            });
        });

        function handleFormSubmit(event) {
            // Evita el envío del formulario si hay un modal de confirmación activo
            if (event.submitter && event.submitter.getAttribute('data-bs-toggle') === 'modal') {
                event.preventDefault();
            }
        }

        function agregarObservacion() {
            // Mostrar modal de confirmación
            var addObservationModal = new bootstrap.Modal(document.getElementById('addObservationModal'));
            addObservationModal.show();
        }

        function confirmAgregarObservacion() {
            const nuevaObservacion = document.getElementById('nueva_observacion').value.trim();
            const observacionesExistentes = document.getElementById('observaciones_existentes');
            const campoObservaciones = document.querySelector('textarea[name="observaciones"]');

            if (nuevaObservacion) {
                // Formatear la fecha actual
                const fechaActual = new Date();
                const dia = String(fechaActual.getDate()).padStart(2, '0');
                const mes = String(fechaActual.getMonth() + 1).padStart(2, '0');
                const anio = fechaActual.getFullYear();
                const fechaFormateada = `${dia}-${mes}-${anio}`;

                // Concatenar la nueva observación con la fecha formateada
                const observacionConFecha = `${fechaFormateada}: ${nuevaObservacion}`;
                observacionesExistentes.value += (observacionesExistentes.value ? '\n' : '') + observacionConFecha;

                // Reflejar el valor actualizado en el campo de observaciones del formulario
                campoObservaciones.value = observacionesExistentes.value;

                // Limpiar el campo de nueva observación
                document.getElementById('nueva_observacion').value = '';

                // Cerrar el modal
                const addObservationModal = bootstrap.Modal.getInstance(document.getElementById('addObservationModal'));
                addObservationModal.hide();
            }
        }


        function validarYConfirmarObservacion() {
            const nuevaObservacion = document.getElementById('nueva_observacion').value.trim();
            const errorMessage = document.getElementById('errorObservationMessage');

            if (!nuevaObservacion) {
                // Mostrar mensaje de error si el campo está vacío
                errorMessage.classList.remove('d-none');
            } else {
                // Ocultar mensaje de error y confirmar la acción
                errorMessage.classList.add('d-none');
                confirmAgregarObservacion();
            }
        }
    </script>
</x-app-layout>
