<x-app-layout>
    <x-slot name="title">Consulta</x-slot>

    <header class="bg-primary masthead">
        <div class="container-fluid" style="margin-top: -50px;">
            <h1 class="text-center bg-white border rounded border-4 border-dark shadow-lg">Crear consulta</h1>
        </div>
        <div class="container text-center" style="margin-bottom: 16px;">
            <form action="{{ route('consultas.store') }}" method="POST" enctype="multipart/form-data" class="text-center">
                @csrf
                <input type="text" name="nombre_consulta"
                    class="border rounded border-5 border-dark form-control form-control-lg m-auto mb-3"
                    placeholder="Ingrese el nombre de la consulta" required style="width: 25%;">
                <textarea name="detalle" class="border rounded border-5 border-dark form-control form-control-lg m-auto"
                    placeholder="Escriba detalladamente su consulta" required></textarea>
                <div class="container border rounded border-3 border-secondary d-lg-flex justify-content-sm-center align-items-sm-center justify-content-lg-center align-items-lg-center mt-3"
                    style="background: rgba(255,255,255,0.46);">
                    <a class="btn btn-primary" role="button" style="background: rgb(62,140,228); margin-right: 32px;"
                        href="{{ route('gestion_consultas_user') }}">Volver</a>
                    <input class="border rounded border-3 border-dark form-control-sm" type="file" name="adjuntos[]"
                        multiple accept="image/*,application/pdf">
                    <button class="btn btn-primary" type="button"
                        style="background: rgb(62,140,228); margin-left: 32px;" data-bs-toggle="modal"
                        data-bs-target="#modal-2">Enviar</button>
                </div>

                <!-- Modal de confirmación -->
                <div class="modal fade" role="dialog" tabindex="-1" id="modal-2">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3 class="modal-title text-center">¿Estás seguro que quieres enviar la consulta?</h3>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p class="text-center">Asegúrate que todos los datos sean correctos antes de enviar tu
                                    consulta</p>
                            </div>
                            <div class="modal-footer">
                                <div class="container">
                                    <div class="row">
                                        <div class="col text-center">
                                            <button class="btn btn-primary" type="button" data-bs-dismiss="modal"
                                                style="background: rgb(62,140,228);">Cancelar</button>
                                        </div>
                                        <div class="col text-center">
                                            <button class="btn btn-primary" type="submit">Aceptar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </header>
</x-app-layout>
