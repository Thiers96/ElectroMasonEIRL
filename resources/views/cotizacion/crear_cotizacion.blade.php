<x-app-layout>
    <x-slot name="title">cotizaciones</x-slot>
    <header class="bg-primary masthead">
        <div class="modal fade" role="dialog" tabindex="-1" id="modal-1">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable modal-fullscreen-lg-down" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title text-uppercase text-center">Seleccione materiales/mano de obra para su cotización</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="height: 365px;">
                        <h4>Materiales</h4>
                        <div class="table-responsive text-center bg-primary border rounded border-5">
                            <table class="table table-striped-columns table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nombre material</th>
                                        <th>Cantidad</th>
                                        <th>Valor</th>
                                        <th><button class="btn btn-danger" type="button">Eliminar Seleccionados</button></th>
                                        <th><button class="btn btn-primary" type="button" style="background: rgb(62,140,245);">Añadir Fila</button></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <select required>
                                                <optgroup label="Seleccione Material">
                                                    <option value="12" selected>Cemento</option>
                                                    <option value="13">Tornillos</option>
                                                    <option value="14">Clavos</option>
                                                </optgroup>
                                            </select>
                                        </td>
                                        <td><input class="form-control-sm" type="number" min="1" max="999" required></td>
                                        <td>[Valor Unidad]</td>
                                        <td class="text-center"><input type="checkbox"></td>
                                    </tr>
                                    <tr></tr>
                                </tbody>
                            </table>
                        </div>
                        <h4 style="margin-top: 12px;">Mano de Obra</h4>
                        <div class="table-responsive text-center bg-primary border rounded border-5">
                            <table class="table table-striped-columns table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nombre Oficio</th>
                                        <th>Cantidad</th>
                                        <th>Valor</th>
                                        <th><button class="btn btn-danger" type="button">Eliminar Seleccionados</button></th>
                                        <th><button class="btn btn-primary" type="button" style="background: rgb(62,140,245);">Añadir Fila</button></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <select required>
                                                <optgroup label="Seleccione Oficio">
                                                    <option value="12" selected>Ayudante Electrico</option>
                                                    <option value="13">Gasfiter</option>
                                                    <option value="14">Carpintero</option>
                                                </optgroup>
                                            </select>
                                        </td>
                                        <td><input class="form-control-sm" type="number" min="1" max="999" required></td>
                                        <td>[Valor]</td>
                                        <td class="text-center"><input type="checkbox"></td>
                                    </tr>
                                    <tr></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="container">
                            <div class="row">
                                <div class="col text-center">
                                    <button class="btn btn-primary" type="button" data-bs-dismiss="modal" style="background: rgb(62,140,228);">Volver</button>
                                </div>
                                <div class="col text-center">
                                    <button class="btn btn-primary" type="button">Aceptar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <h1 class="text-center bg-white border rounded border-4 border-dark shadow-lg">Crear Cotización</h1>
        </div>
        <div class="container" style="margin-top: 12px;">
            <div class="table-responsive border rounded border-4 border-dark" style="background: #ffffff;">
                <table class="table table-striped-columns table-bordered">
                    <thead class="border rounded border-2 border-dark">
                        <tr>
                            <th>Nombre Cotización</th>
                            <th>Detalle</th>
                            <th>Nombre Cliente</th>
                            <th>Fecha</th>
                            <th>Archivos</th>
                            <th>Selecciona Materiales</th>
                        </tr>
                    </thead>
                    <tbody class="border rounded border-2 border-dark">
                        <tr>
                            <td><input type="text" placeholder="Ingrese nombre" required></td>
                            <td><textarea placeholder="Ingrese los detalles" style="width: 250px;" required></textarea></td>
                            <td><input type="text" placeholder="Nombre y apellido cliente" style="width: 189px;" required></td>
                            <td><input type="date" required></td>
                            <td><input type="file"></td>
                            <td><button class="btn btn-primary" type="button" style="background: rgb(62,140,228);" data-bs-target="#modal-1" data-bs-toggle="modal">Materiales</button></td>
                        </tr>
                        <tr></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="container" style="margin-top: 16px;width: 360px;">
            <h3 class="text-center border rounded border-5 border-dark shadow-lg" style="background: #ffffff;">Vista previa Cotizacion</h3>
        </div>
        
        <!-- Table for Cotizacion Preview -->
        <div class="container text-center border rounded border-2 border-white" style="margin-top: 20px;">
            <div class="row">
                <div class="col">
                    <div class="table-responsive border rounded border-4 border-dark" style="background: #ffffff;">
                        <table class="table table-striped-columns table-bordered">
                            <thead>
                                <tr>
                                    <th>Material/Mano de Obra</th>
                                    <th>Detalle</th>
                                    <th>Cantidad</th>
                                    <th>Unidad de Medida</th>
                                    <th>Valor Unitario</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>[material]</td>
                                    <td>[Detalle del material]</td>
                                    <td>[cantidad]</td>
                                    <td>[Unidad de medida]</td>
                                    <td>[Valor unitario]</td>
                                    <td>[Subtotal]</td>
                                </tr>
                                <tr>
                                    <td>[Mano de Obra]</td>
                                    <td>[Detalle de mano de obra]</td>
                                    <td>[cantidad]</td>
                                    <td>[Unidad de medida]</td>
                                    <td>[Valor unitario]</td>
                                    <td>[Subtotal]</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- Resumen de Costos -->
            <div class="row">
                <div class="col" style="margin-top: 15px;">
                    <div class="table-responsive border rounded border-4 border-dark" style="background: #ffffff;">
                        <table class="table table-striped-columns table-bordered">
                            <thead>
                                <tr>
                                    <th>Resumen de costos</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Subtotal</td>
                                    <td>[Subtotal]</td>
                                </tr>
                                <tr>
                                    <td>IVA (19%)</td>
                                    <td>[IVA]</td>
                                </tr>
                                <tr>
                                    <td>Total a pagar</td>
                                    <td>[Subtotal + IVA]</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col text-start" style="margin-top: 15px;">
                    <p class="border rounded border-5 border-dark shadow-lg" style="background: #ffffff;">Detalles adicionales:<br>- detalles detalles detalles detalles.<br>- detalles detalles detalles detalles.<br>- detalles detalles detalles detalles.</p>
                </div>
            </div>
        </div>
        
        <div class="container border rounded border-3 border-secondary d-lg-flex justify-content-lg-center align-items-lg-center" style="margin-top: 16px;background: rgba(255,255,255,0.46);">
            <button class="btn btn-primary" type="button" style="background: rgb(62,140,228);margin-right: 32px;">Volver</button>
            <button class="btn btn-primary" type="submit" style="background: rgb(62,140,228);margin-right: 27px;">Generar</button>
        </div>
    </header>
</x-app-layout>
