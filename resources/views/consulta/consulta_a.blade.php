<x-app-layout>
    <x-slot name="title">Consultas</x-slot>
    <header class="bg-primary masthead">
        <div class="container mt-5">
            <h1 class="text-center bg-white border rounded border-4 border-dark shadow-lg">Consultas</h1>

            <!-- Tabla de Consultas -->
            <div class="table-responsive text-center border rounded border-5"
                style="background: #ffffff; margin-bottom: 16px;">
                <table class="table table-striped-columns table-hover table-bordered">
                    <thead>
                        <tr class="border rounded">
                            <th class="border rounded border-dark">Consulta 01</th>
                            <th class="border rounded border-dark"><strong>[Nombre] [Apellido]</strong></th>
                            <th class="border rounded border-dark"><strong>dd/mm/aaaa</strong></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center border rounded border-3 border-dark shadow-lg" colspan="3">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla quis urna purus...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Imágenes de consulta -->
            <div class="row">
                <div class="col-6">
                    <img class="img-fluid border rounded border-5 border-dark"
                        src="{{ asset('img/instalacion-electrica-domiciliaria.jpg') }}">
                </div>
                <div class="col-6">
                    <img class="img-fluid border rounded border-5 border-dark" src="{{ asset('img/Tablero.jpg') }}">
                </div>
            </div>

            <!-- Responder Consulta -->
            <div class="row mt-3">
                <div class="col-1 invisible"></div>
                <div class="col text-center p-3"
                    style="background: #ffffff; border: solid 1px #212529; border-radius: 5px;">
                    <h3>Responder consulta</h3>
                    <textarea class="form-control-lg" placeholder="Mensaje de respuesta" style="width: 325px;" required></textarea>
                    <div class="d-flex justify-content-center mt-3">
                        <a class="btn btn-primary mx-2" href="#">Crear Cotizacion</a>
                        <button class="btn btn-primary mx-2" data-bs-toggle="modal" data-bs-target="#modal-1">Adjuntar
                            Cotizacion</button>
                        <button class="btn btn-primary mx-2" data-bs-toggle="modal"
                            data-bs-target="#modal-2">Enviar</button>
                    </div>
                </div>
                <div class="col-1 invisible"></div>
            </div>
        </div>

        <!-- Modal Seleccionar Cotización -->
        <div class="modal fade" id="modal-1" tabindex="-1" aria-labelledby="modal-1-label" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal-1-label">Seleccione la cotización</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive text-center border rounded border-4 border-dark">
                            <table class="table table-striped-columns table-bordered">
                                <thead class="border rounded border-2 border-dark">
                                    <tr>
                                        <th>Nombre Cotización</th>
                                        <th>Detalle</th>
                                        <th>Nombre Cliente</th>
                                        <th>Fecha</th>
                                        <th>Seleccione</th>
                                    </tr>
                                </thead>
                                <tbody class="border rounded border-2 border-dark">
                                    <tr>
                                        <td>Cotización 1</td>
                                        <td>[Detalles de la Cotización]</td>
                                        <td>[Nombre] [Apellido]</td>
                                        <td>[dd/mm/aaaa]</td>
                                        <td class="d-flex justify-content-center"><input type="checkbox"></td>
                                    </tr>
                                    <tr>
                                        <td>Cotización 2</td>
                                        <td>[Detalles de la Cotización]</td>
                                        <td>[Nombre] [Apellido]</td>
                                        <td>[dd/mm/aaaa]</td>
                                        <td class="d-flex justify-content-center"><input type="checkbox"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Volver</button>
                        <button type="button" class="btn btn-primary">Aceptar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Confirmación de Envío -->
        <div class="modal fade" id="modal-2" tabindex="-1" aria-labelledby="modal-2-label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title" id="modal-2-label">¿Estás seguro que quieres enviar la respuesta?</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-center">Asegúrate que todos los datos sean correctos antes de enviar la
                            respuesta.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Aceptar</button>
                    </div>
                </div>
            </div>
        </div>
    </header>
</x-app-layout>
