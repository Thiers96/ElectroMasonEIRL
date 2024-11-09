<x-app-layout>
    <x-slot name="title">Proyecto</x-slot>
<div class="container mt-5">
    <header class="bg-primary masthead">
        <div class="container">
            <h1 class="text-center bg-white border rounded border-4 border-dark shadow-lg">Crear Proyectos</h1>
        </div>
        <div class="container" style="margin-top: 12px;">
            <div class="table-responsive border rounded border-4 border-dark" style="background: #ffffff;">
                <table class="table table-striped-columns table-bordered">
                    <thead class="border rounded border-2 border-dark">
                        <tr>
                            <th style="width: 220.688px;">Nombre&nbsp;<strong>Proyecto</strong></th>
                            <th style="width: 298.047px;">Detalle</th>
                            <th style="width: 219.781px;">Nombre Cliente</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Termino</th>
                            <th>Selecciona Cotización</th>
                        </tr>
                    </thead>
                    <tbody class="border rounded border-2 border-dark">
                        <tr>
                            <td><input type="text" placeholder="Ingrese nombre" required></td>
                            <td><textarea placeholder="Ingrese los detalles" style="width: 250px;" required></textarea></td>
                            <td><input type="text" placeholder="Nombre y apellido cliente" style="width: 189px;" required></td>
                            <td><input type="date" required></td>
                            <td><input type="date" required></td>
                            <td><button class="btn btn-primary" type="button" style="background: rgb(62,140,228);" data-bs-toggle="modal" data-bs-target="#cotizacionModal">Adjuntar Cotización</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="container" style="width: 360px; margin-top: 16px;">
            <h3 class="text-center border rounded border-5 border-dark shadow-lg" style="background: #ffffff;">Vista previa Proyecto</h3>
        </div>
        <div class="container border rounded border-3 border-secondary d-lg-flex justify-content-lg-center align-items-lg-center" style="margin-top: 16px; background: rgba(255,255,255,0.46);">
            <a class="btn btn-primary" role="button" style="background: rgb(62,140,228); margin-right: 32px;" href="{{ route('gestion_proyectos') }}">Volver</a>
            <button class="btn btn-primary" type="submit" style="background: rgb(62,140,228); margin-right: 27px;">Generar</button>
        </div>
    </header>
</div>

<!-- Modal para Selección de Cotización -->
<div class="modal fade" id="cotizacionModal" tabindex="-1" aria-labelledby="cotizacionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="cotizacionModalLabel">Seleccione la cotización</h4>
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
                                <td class="d-lg-flex justify-content-center"><input type="checkbox"></td>
                            </tr>
                            <tr>
                                <td>Cotización 2</td>
                                <td>[Detalles de la Cotización]</td>
                                <td>[Nombre] [Apellido]</td>
                                <td>[dd/mm/aaaa]</td>
                                <td class="d-lg-flex justify-content-center"><input type="checkbox"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <div class="container">
                    <div class="row">
                        <div class="col text-center"><button class="btn btn-light" type="button" data-bs-dismiss="modal" style="background: rgb(62,140,228);">Volver</button></div>
                        <div class="col text-center"><button class="btn btn-primary" type="button">Aceptar</button></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
