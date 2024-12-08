<x-app-layout>
    <x-slot name="title">Consulta</x-slot>

    <header class="bg-primary masthead">
        <div class="container">
            <h1 class="text-center bg-white border rounded shadow-lg p-3">Crear consulta</h1>

            <form id="form-crear-consulta" action="{{ route('consultas.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="table-responsive border rounded" style="background: #ffffff;">
                    <table class="table table-striped-columns table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 50%;">Asunto&nbsp;<strong>Consulta</strong></th>
                                <th style="width: 50%;">Adjuntar Archivos</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <input type="text" name="nombre_consulta"
                                        placeholder="Ingrese el asunto de la cunsulta" class="form-control" required>
                                </td>
                                <td>
                                    <input class="border rounded border-3 border-dark form-control-sm" type="file"
                                        id="file-input" multiple accept="image/*,application/pdf"
                                        onchange="handleFileSelect()">
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <label for="detalle" class="form-label"><strong>Detalle de la
                                            Consulta</strong></label>
                                    <textarea name="detalle" id="detalle" placeholder="Escriba detalladamente su consulta" class="form-control"
                                        style="height: 150px;" required></textarea>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Vista previa de los archivos adjuntos -->
                <div id="preview" class="border rounded mt-3 p-3" style="background: #f9f9f9;">
                    <h5>Vista Previa de Archivos Adjuntados:</h5>
                    <div id="files-preview"></div>
                </div>

                <!-- Inputs ocultos para adjuntos -->
                <div id="hidden-file-inputs" style="display: none;"></div>
            </form>

            <div class="container border rounded border-1 border-secondary d-lg-flex justify-content-lg-center align-items-lg-center p-2"
                style="margin-top: 16px; background: rgba(255,255,255,0.46);">
                <a class="btn btn-primary" role="button" style="background: rgb(62,140,228); margin-right: 32px;"
                    href="{{ route('gestion_consultas_user') }}">Volver</a>
                <button class="btn btn-primary" type="button" style="background: rgb(62,140,228); margin-right: 27px;"
                    data-bs-toggle="modal" data-bs-target="#confirmacionModal">Enviar</button>
            </div>
        </div>

        <!-- Modal de Confirmación -->
        <div class="modal fade" id="confirmacionModal" tabindex="-1" aria-labelledby="confirmacionModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="confirmacionModalLabel">Confirmación de Envío de Consulta</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Contenedor para errores -->
                        <div id="errorMessages" class="alert alert-danger d-none" role="alert">
                            <ul id="errorList"></ul>
                        </div>
                        <p>¿Está seguro de que desea enviar esta consulta?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" id="confirmar-envio">Aceptar</button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <script>
        let selectedFiles = [];

        function handleFileSelect() {
            const input = document.getElementById('file-input');
            const files = Array.from(input.files);
            selectedFiles = selectedFiles.concat(files);
            updateFilePreview();
            updateHiddenInputs();
        }

        function updateFilePreview() {
            const preview = document.getElementById('files-preview');
            preview.innerHTML = '';
            if (selectedFiles.length === 0) {
                preview.innerHTML = '<p>No hay archivos adjuntados.</p>';
            } else {
                selectedFiles.forEach((file, index) => {
                    const listItem = document.createElement('div');
                    listItem.className = 'd-flex justify-content-between align-items-center mb-2';
                    let fileContent = '';
                    if (file.type.startsWith('image/')) {
                        fileContent =
                            `<img src="${URL.createObjectURL(file)}" alt="${file.name}" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">`;
                    } else if (file.type === 'application/pdf') {
                        fileContent =
                            `<embed src="${URL.createObjectURL(file)}" type="application/pdf" width="100" height="100">`;
                    }
                    listItem.innerHTML = `
                        <div class="d-flex align-items-center">
                            ${fileContent}
                            <span class="ms-2">${file.name}</span>
                        </div>
                        <button type="button" class="btn btn-sm btn-danger" onclick="removeFile(${index})">Eliminar</button>
                    `;
                    preview.appendChild(listItem);
                });
            }
        }

        function updateHiddenInputs() {
            const hiddenInputsContainer = document.getElementById('hidden-file-inputs');
            hiddenInputsContainer.innerHTML = '';
            selectedFiles.forEach((file, index) => {
                const input = document.createElement('input');
                input.type = 'file';
                input.name = 'adjuntos[]';
                input.files = new DataTransfer().files;
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                input.files = dataTransfer.files;
                hiddenInputsContainer.appendChild(input);
            });
        }

        function removeFile(index) {
            selectedFiles.splice(index, 1);
            updateFilePreview();
            updateHiddenInputs();
        }

        function submitForm() {
            document.getElementById('form-crear-consulta').submit();
        }

        // Validaciones 
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('form-crear-consulta');
            const aceptarButton = document.getElementById('confirmar-envio');
            const errorMessagesContainer = document.getElementById('errorMessages');
            const errorList = document.getElementById('errorList');
            const nombreConsultaInput = form.querySelector('input[name="nombre_consulta"]');
            const detalleTextarea = form.querySelector('textarea[name="detalle"]');
            const fileInput = document.getElementById('file-input');
            const confirmacionModal = new bootstrap.Modal(document.getElementById('confirmacionModal'));

            // Flag para saber si ya se mostró el aviso sobre los archivos adjuntos
            let avisoArchivosMostrado = false;

            // Validación al confirmar el envío
            aceptarButton.addEventListener('click', function() {
                // Limpiar errores previos
                errorMessagesContainer.classList.add('d-none');
                errorList.innerHTML = '';

                // Validar campos obligatorios
                const errores = [];
                const nombreConsulta = nombreConsultaInput.value.trim();
                const detalleConsulta = detalleTextarea.value.trim();
                const archivosAdjuntos = fileInput.files.length;

                if (!nombreConsulta) {
                    errores.push('El asunto de la consulta es obligatorio.');
                }

                if (!detalleConsulta) {
                    errores.push('El detalle de la consulta es obligatorio.');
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

                // Aviso sobre los archivos adjuntos (opcional)
                if (archivosAdjuntos === 0 && !avisoArchivosMostrado) {
                    const li = document.createElement('li');
                    li.textContent =
                        'No se han adjuntado archivos. Esto es opcional, pero se recomienda hacerlo.';
                    errorList.appendChild(li);

                    errorMessagesContainer.classList.remove('d-none');
                    avisoArchivosMostrado = true; // Marcar que ya se mostró el aviso
                    return; // Mostrar aviso pero no detener en el segundo intento
                }

                // Si no hay errores obligatorios, cerrar el modal y enviar el formulario
                confirmacionModal.hide(); // Cerrar modal manualmente
                form.submit();
            });
        });
    </script>
</x-app-layout>
