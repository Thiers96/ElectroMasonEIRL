<x-app-layout>
    <x-slot name="title">Proyecto</x-slot>
    <header class="bg-primary masthead">
        <div class="container">
            <h1 class="text-center bg-white border rounded shadow-lg p-3">Crear Proyectos</h1>


            <form id="form-crear-proyecto" action="{{ route('proyectos.store') }}" method="POST">
                @csrf
                <div class="table-responsive border rounded" style="background: #ffffff;">
                    <table class="table table-striped-columns table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 220.688px;">Nombre&nbsp;<strong>Proyecto</strong></th>
                                <th style="width: 219.781px;">Nombre Cliente</th>
                                <th>Fecha Inicio Proyecto</th>
                                <th>Fecha Término Proyecto</th>
                                <th>Ciudad</th>
                                <th>Selecciona Cotización</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <input type="text" name="nombre_proyecto" placeholder="Ingrese nombre"
                                        class="form-control" required>
                                </td>
                                <td>
                                    <select name="cliente_id" id="select-cliente" class="form-control" required>
                                        <option value="" disabled selected>Seleccione un cliente</option>
                                        <optgroup label="Usuarios">
                                            @foreach ($clientes as $cliente)
                                                @if (!$cliente->empresa)
                                                    <option value="{{ $cliente->id }}">{{ $cliente->name }}</option>
                                                @endif
                                            @endforeach
                                        </optgroup>
                                        <optgroup label="Empresas">
                                            @foreach ($clientes as $cliente)
                                                @if ($cliente->empresa)
                                                    <option value="{{ $cliente->id }}">
                                                        {{ $cliente->empresa }} ({{ $cliente->name }})
                                                    </option>
                                                @endif
                                            @endforeach
                                        </optgroup>
                                    </select>
                                </td>
                                <td>
                                    <input type="date" id="fecha-inicio" name="fecha_ini" class="form-control"
                                        required>
                                </td>
                                <td>
                                    <input type="date" id="fecha-termino" name="fecha_fin" class="form-control"
                                        required>
                                </td>
                                <td>
                                    <select name="ciudad_id" id="ciudad" class="form-control" required>
                                        <option value="" disabled selected>Seleccione una ciudad</option>
                                        @foreach ($ciudades as $ciudad)
                                            <option value="{{ $ciudad->id }}">{{ $ciudad->nombre }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <button class="btn btn-primary form-control" type="button" data-bs-toggle="modal"
                                        data-bs-target="#cotizacionModal" style="background: rgb(62,140,228);">
                                        Adjuntar Cotización
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="6">
                                    <label for="detalle" class="form-label"><strong>Detalle del
                                            Proyecto</strong></label>
                                    <textarea name="detalle" id="detalle" placeholder="Ingrese los detalles" class="form-control"
                                        style="width: 100%; height: 150px;" required></textarea>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="6" class="text-center">
                                    <a class="btn btn-primary" role="button"
                                        style="background: rgb(62,140,228); margin-right: 20px;"
                                        href="{{ route('gestion_proyectos') }}">
                                        Volver
                                    </a>
                                    <button class="btn btn-primary" type="button"
                                        style="background: rgb(62,140,228); margin-left: 20px;" data-bs-toggle="modal"
                                        data-bs-target="#confirmacionModal">
                                        Generar
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <input type="hidden" name="cotizacion_id" id="cotizacion_id">
                <input type="hidden" name="fase_id" value="1">
                <input type="hidden" name="observaciones" value="Sin Problemas">
            </form>
        </div>

        <!-- Modal de Confirmación -->
        <div class="modal fade" id="confirmacionModal" tabindex="-1" role="dialog"
            aria-labelledby="confirmacionModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="confirmacionModalLabel">Confirmación de Creación de Proyecto</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>¿Está seguro de que desea crear este proyecto?</p>
                        <!-- Contenedor de mensajes de error -->
                        <div id="errorMessages" class="alert alert-danger d-none" role="alert">
                            <ul id="errorList"></ul>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button class="btn btn-primary" type="button"
                            onclick="validarYCrearProyecto()">Aceptar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Seleccionar Cotización -->
        <div class="modal fade" id="cotizacionModal" tabindex="-1" aria-labelledby="cotizacionModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <!-- Formulario para seleccionar la cotización -->
                    <form id="form-seleccionar-cotizacion">
                        @csrf
                        <!-- Enviar el cotizacion_id seleccionado oculto -->
                        <input type="hidden" name="cotizacion_id" id="cotizacion_id">

                        <div class="modal-header">
                            <h4 class="modal-title" id="cotizacionModalLabel">Seleccione la cotización</h4>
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
                                                        value="{{ $cotizacion->id }}"
                                                        onclick="setCotizacionId('{{ $cotizacion->id }}')">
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

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Configuración inicial de fechas
                const fechaInicio = document.getElementById('fecha-inicio');
                const fechaTermino = document.getElementById('fecha-termino');
                const fechaActual = new Date();

                const formatoFecha = (fecha) => {
                    const year = fecha.getFullYear();
                    const month = String(fecha.getMonth() + 1).padStart(2, '0');
                    const day = String(fecha.getDate()).padStart(2, '0');
                    return `${year}-${month}-${day}`;
                };

                // Fecha mínima para fecha de inicio (una semana atrás)
                const fechaMinima = new Date(fechaActual);
                fechaMinima.setDate(fechaActual.getDate() - 7);

                fechaInicio.min = formatoFecha(fechaMinima);
                fechaInicio.value = formatoFecha(fechaActual);

                // Configurar restricciones iniciales para fecha término
                if (fechaInicio.value) {
                    fechaTermino.setAttribute('min', fechaInicio.value);
                }

                // Actualizar fecha mínima de término al cambiar fecha de inicio
                fechaInicio.addEventListener('change', function() {
                    if (fechaInicio.value) {
                        fechaTermino.setAttribute('min', fechaInicio.value);
                    }
                });

                // Validación al cerrar el modal de cotización
                document.getElementById('seleccionar-cotizacion').addEventListener('click', function() {
                    const cotizacionInput = document.getElementById('cotizacion_id').value.trim();
                    if (!cotizacionInput) {
                        alert('Debe seleccionar una cotización antes de continuar.');
                    }
                });
            });

            // Función para establecer la cotización seleccionada
            function setCotizacionId(id) {
                const cotizacionInput = document.getElementById('cotizacion_id');
                cotizacionInput.value = id;
                console.log(`Cotización seleccionada: ${id}`);
            }

            // Validación y envío del formulario
            function validarYCrearProyecto() {
                const errorMessages = document.getElementById('errorMessages');
                const errorList = document.getElementById('errorList');

                // Limpiar mensajes de error
                errorList.innerHTML = '';
                errorMessages.classList.add('d-none');

                // Obtener valores de los campos
                const nombreProyecto = document.querySelector('input[name="nombre_proyecto"]').value.trim();
                const cliente = document.querySelector('select[name="cliente_id"]').value.trim();
                const fechaInicio = document.querySelector('input[name="fecha_ini"]').value.trim();
                const fechaTermino = document.querySelector('input[name="fecha_fin"]').value.trim();
                const ciudad = document.querySelector('select[name="ciudad_id"]').value.trim();
                const cotizacion = document.getElementById('cotizacion_id').value.trim();
                const detalles = document.querySelector('textarea[name="detalle"]').value.trim();

                // Validar campos obligatorios
                const errores = [];
                if (!nombreProyecto) errores.push('El nombre del proyecto es obligatorio.');
                if (!cliente) errores.push('Debe seleccionar un cliente.');
                if (!fechaInicio) errores.push('Debe seleccionar una fecha de inicio.');
                if (!fechaTermino) errores.push('Debe seleccionar una fecha de término.');
                if (!ciudad) errores.push('Debe seleccionar una ciudad.');
                if (!cotizacion) errores.push('Debe adjuntar una cotización.');
                if (!detalles) errores.push('Los detalles del proyecto son obligatorios.');

                // Mostrar errores si existen
                if (errores.length > 0) {
                    errores.forEach(error => {
                        const li = document.createElement('li');
                        li.textContent = error;
                        errorList.appendChild(li);
                    });
                    errorMessages.classList.remove('d-none');
                } else {
                    // Enviar formulario si no hay errores
                    document.getElementById('form-crear-proyecto').submit();
                }
            }

            // jQuery para inicializar select2
            $(document).ready(function() {
                $('#select-cliente').select2({
                    placeholder: "Seleccione un cliente",
                    allowClear: true,
                    width: 'resolve'
                });

                $('#ciudad').select2({
                    placeholder: "Seleccione una ciudad",
                    allowClear: true,
                    width: 'resolve'
                });
            });
        </script>

    </header>
</x-app-layout>
