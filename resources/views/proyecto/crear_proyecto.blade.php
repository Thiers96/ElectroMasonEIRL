<x-app-layout>
    <x-slot name="title">Proyecto</x-slot>
    <header class="bg-primary masthead">
        <div class="container">
            <h1 class="text-center bg-white border rounded border-4 border-dark shadow-lg">Crear Proyectos</h1>
        </div>
        <div class="container" style="margin-top: 12px;">
            <form id="form-crear-proyecto" action="{{ route('proyectos.store') }}" method="POST">
                @csrf
                <div class="table-responsive border rounded border-4 border-dark" style="background: #ffffff;">
                    <table class="table table-striped-columns table-bordered">
                        <thead class="border rounded border-2 border-dark">
                            <tr>
                                <th style="width: 220.688px;">Nombre&nbsp;<strong>Proyecto</strong></th>
                                <th style="width: 219.781px;">Nombre Cliente</th>
                                <th>Fecha Inicio Proyecto</th>
                                <th>Fecha Término Proyecto</th>
                                <th>Ciudad</th>
                                <th>Selecciona Cotización</th>
                            </tr>
                        </thead>
                        <tbody class="border rounded border-2 border-dark">
                            <tr>
                                <td>
                                    <input type="text" name="nombre_proyecto" placeholder="Ingrese nombre"
                                        class="form-control" required>
                                </td>
                                <td>
                                    <select name="cliente_id" id="select-cliente" class="form-control" required>
                                        <option value="" disabled selected>Seleccione un cliente</option>
                                        <optgroup label="Clientes">
                                            @foreach ($clientes as $cliente)
                                                <option value="{{ $cliente->id }}">{{ $cliente->name }}</option>
                                            @endforeach
                                        </optgroup>
                                        <optgroup label="Administradores">
                                            @foreach ($administradores as $admin)
                                                <option value="{{ $admin->id }}">{{ $admin->name }}</option>
                                            @endforeach
                                        </optgroup>
                                    </select>
                                </td>
                                <td>
                                    <input type="date" name="fecha_ini" class="form-control" required>
                                </td>
                                <td>
                                    <input type="date" name="fecha_fin" class="form-control" required>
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
                        </tbody>
                    </table>
                </div>
                <input type="hidden" name="cotizacion_id" id="cotizacion_id">
                <input type="hidden" name="fase_id" value="1">
                <input type="hidden" name="observaciones" value="Sin Problemas">
            </form>
        </div>

        <div class="container border rounded border-3 border-secondary d-lg-flex justify-content-lg-center align-items-lg-center"
            style="margin-top: 16px; background: rgba(255,255,255,0.46);">
            <a class="btn btn-primary" role="button" style="background: rgb(62,140,228); margin-right: 32px;"
                href="{{ route('gestion_proyectos') }}">Volver</a>
            <button class="btn btn-primary" type="button" style="background: rgb(62,140,228); margin-right: 27px;"
                data-bs-toggle="modal" data-bs-target="#confirmacionModal">Generar</button>
        </div>

        <!-- Modal de Confirmación -->
        <div class="modal fade" id="confirmacionModal" tabindex="-1" aria-labelledby="confirmacionModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="confirmacionModalLabel">Confirmación de Creación de Proyecto</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>¿Está seguro de que desea crear este proyecto?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary"
                            onclick="document.getElementById('form-crear-proyecto').submit();">Aceptar</button>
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
            function setCotizacionId(id) {
                document.getElementById('cotizacion_id').value = id;
            }

            $(document).ready(function() {
                // Inicializar select2 para el campo de selección de clientes
                $('#select-cliente').select2({
                    placeholder: "Seleccione un cliente",
                    allowClear: true,
                    width: 'resolve' // Ajustar el ancho automáticamente
                });

                // Inicializar select2 para el campo de selección de ciudades
                $('#ciudad').select2({
                    placeholder: "Seleccione una ciudad",
                    allowClear: true,
                    width: 'resolve' // Ajustar el ancho automáticamente
                });
            });
        </script>
    </header>
</x-app-layout>
