<x-app-layout>
    <x-slot name="title">cotizaciones</x-slot>
    <!-- Comienza el encabezado -->
    <header class="bg-primary masthead">

        <!-- Modal para la selección de materiales y mano de obra -->
        <div class="modal fade" role="dialog" tabindex="-1" id="modal-1">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable modal-fullscreen-lg-down"
                role="document">
                <div class="modal-content">
                    <!-- Encabezado del modal -->
                    <div class="modal-header">
                        <h3 class="modal-title text-uppercase text-center">Seleccione materiales/mano de obra para su
                            cotización</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <!-- Cuerpo del modal -->
                    <div class="modal-body">
                        <!-- Tabla de selección de Materiales -->
                        <h4>Materiales</h4>
                        <div class="table-responsive text-center bg-primary border rounded border-5 mb-4">
                            <table class="table table-striped-columns table-bordered" id="materiales-table">
                                <thead>
                                    <tr>
                                        <th>Nombre material</th>
                                        <th>Cantidad</th>
                                        <th>Unidad de Medida</th>
                                        <th>Valor</th>
                                        <th>Subtotal</th>
                                        <th><button class="btn btn-danger"
                                                onclick="eliminarFilasSeleccionadas('materiales-body')">Eliminar
                                                Seleccionados</button></th>
                                        <th><button class="btn btn-primary"
                                                onclick="agregarFila('materiales-body')">Añadir Fila</button></th>
                                    </tr>
                                </thead>
                                <tbody id="materiales-body">
                                    <tr>
                                        <td>
                                            <select class="form-select material-select"
                                                onchange="cargarDatosMaterial(this)">
                                                <option value="" selected>Seleccione Material</option>
                                                @foreach ($materiales as $material)
                                                    <option value="{{ $material->id }}"
                                                        data-detalle="{{ $material->detalle }}"
                                                        data-unidad="{{ $material->unidad_medida }}"
                                                        data-valor="{{ $material->valor }}">
                                                        {{ $material->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td><input class="form-control cantidad" type="number" min="1"
                                                value="" onchange="calcularSubtotal(this)" required></td>
                                        <td><input class="form-control unidad-medida" type="text" readonly></td>
                                        <td><input class="form-control valor-unitario" type="number" readonly></td>
                                        <td><input class="form-control subtotal" type="number" readonly></td>
                                        <td class="text-center"><input type="checkbox" class="eliminar-checkbox"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Tabla de selección de Mano de Obra -->
                        <h4>Mano de Obra</h4>
                        <div class="table-responsive text-center bg-primary border rounded border-5">
                            <table class="table table-striped-columns table-bordered" id="mano-obra-table">
                                <thead>
                                    <tr>
                                        <th>Nombre Oficio</th>
                                        <th>Cantidad</th>
                                        <th>Número de Jornadas</th>
                                        <th>Valor</th>
                                        <th>Subtotal</th>
                                        <th><button class="btn btn-danger"
                                                onclick="eliminarFilasSeleccionadas('mano-obra-body')">Eliminar
                                                Seleccionados</button></th>
                                        <th><button class="btn btn-primary"
                                                onclick="agregarFila('mano-obra-body')">Añadir Fila</button></th>
                                    </tr>
                                </thead>
                                <tbody id="mano-obra-body">
                                    <tr>
                                        <td>
                                            <select class="form-select oficio-select"
                                                onchange="cargarDatosOficio(this); calcularSubtotalOficioGeneral(this)">
                                                <option value="" selected>Seleccione Oficio</option>
                                                @foreach ($manoObras as $manoObra)
                                                    <option value="{{ $manoObra->id }}"
                                                        data-valor="{{ $manoObra->valor }}">
                                                        {{ $manoObra->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td><input class="form-control cantidad-oficio" type="number" min="1"
                                                value="" oninput="calcularSubtotalOficioGeneral(this)" required>
                                        </td>
                                        <td><input class="form-control numero-jornadas" type="number" min="1"
                                                value="" oninput="calcularSubtotalOficioGeneral(this)" required>
                                        </td>
                                        <td><input class="form-control valor-oficio" type="number" readonly></td>
                                        <td><input class="form-control subtotal-oficio" type="number" readonly></td>
                                        <td class="text-center"><input type="checkbox" class="eliminar-checkbox"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <script>
                            function cargarDatosOficio(selectElement) {
                                // Cargar el valor del oficio seleccionado en el campo de valor
                                const selectedOption = selectElement.options[selectElement.selectedIndex];
                                const valorOficio = selectedOption.getAttribute('data-valor');
                                const row = selectElement.closest('tr');
                                row.querySelector('.valor-oficio').value = valorOficio;
                                calcularSubtotalOficioGeneral(row);
                            }

                            function calcularSubtotalOficioGeneral(element) {
                                // Encontrar la fila que contiene el elemento
                                const row = element.closest('tr');
                                // Obtener los valores de cantidad, número de jornadas y valor
                                const cantidad = parseFloat(row.querySelector('.cantidad-oficio').value) || 0;
                                const numeroJornadas = parseFloat(row.querySelector('.numero-jornadas').value) || 0;
                                const valor = parseFloat(row.querySelector('.valor-oficio').value) || 0;
                                // Calcular el subtotal
                                const subtotal = cantidad * numeroJornadas * valor;
                                // Asignar el subtotal al campo correspondiente
                                row.querySelector('.subtotal-oficio').value = subtotal > 0 ? subtotal.toFixed(2) : "0.00";
                            }
                        </script>
                    </div>

                    <!-- Pie del modal con botones de acción -->
                    <div class="modal-footer">
                        <div class="container">
                            <div class="row">
                                <!-- Botón "Volver" alineado a la izquierda -->
                                <div class="col text-start">
                                    <button class="btn btn-primary" type="button" data-bs-dismiss="modal">
                                        Volver
                                    </button>
                                </div>
                                <!-- Botón "Aceptar" alineado a la derecha -->
                                <div class="col text-end">
                                    <button class="btn btn-primary" type="button" onclick="validarCamposYGenerarPDF()">
                                        Aceptar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulario para crear cotización -->
        <div class="container">
            <h1 class="text-center bg-white border rounded shadow-lg p-3">Crear Cotización</h1>
        </div>

        <div class="container">
            <div class="table-responsive border rounded" style="background: #ffffff;">
                <table class="table table-striped-columns table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 33%;">Nombre&nbsp;<strong>Cotización</strong></th>
                            <th style="width: 33%;">Nombre Cliente</th>
                            <th style="width: 33%">Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <input type="text" class="form-control" placeholder="Ingrese nombre"
                                    id="nombreCotizacion" required>
                            </td>
                            <td>
                                <select class="form-select" id="nombreClienteSelect"
                                    onchange="actualizarNombreCliente()">
                                    <option value="" selected>Seleccione Cliente</option>
                                    <optgroup label="Usuarios">
                                        @isset($clientes)
                                            @foreach ($clientes as $cliente)
                                                @if (!$cliente->empresa)
                                                    <option value="{{ $cliente->id }}" data-empresa=""
                                                        data-nombre="{{ $cliente->name }}">
                                                        {{ $cliente->name }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        @endisset
                                    </optgroup>
                                    <optgroup label="Empresas">
                                        @isset($clientes)
                                            @foreach ($clientes as $cliente)
                                                @if ($cliente->empresa)
                                                    <option value="{{ $cliente->id }}"
                                                        data-empresa="{{ $cliente->empresa }}"
                                                        data-nombre="{{ $cliente->name }}">
                                                        {{ $cliente->empresa }} ({{ $cliente->name }})
                                                    </option>
                                                @endif
                                            @endforeach
                                        @endisset
                                    </optgroup>
                                </select>
                                <input type="hidden" id="nombreCliente" name="nombreCliente">
                            </td>
                            <td>
                                <input type="date" class="form-control" id="fechaCotizacion" required>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5">
                                <label for="detalleCotizacion" class="form-label">
                                    <strong>Detalle de la Cotización</strong>
                                </label>
                                <textarea class="form-control" placeholder="Ingrese los detalles" id="detalleCotizacion"
                                    style="width: 100%; height: 150px;" required></textarea>
                            </td>
                        </tr>
                        <tr>
                            <th>Seleccionar Materiales</th>
                            <th>Adjuntar PDF</th>
                        </tr>
                        <tr>
                            <td>
                                <button class="btn btn-primary form-control" type="button" data-bs-target="#modal-1"
                                    data-bs-toggle="modal" style="background: rgb(62,140,228);">
                                    Materiales
                                </button>
                            </td>
                            <td>
                                <input type="file" sclass="form-control" id="archivoPdf" accept="application/pdf"
                                    required>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="container mb-3 mt-3">
                    <div class="row">
                        <div class="col text-center">
                            <button class="btn btn-secondary" type="button" onclick="window.history.back();">
                                Volver
                            </button>
                        </div>
                        <div class="col text-center">
                            <button class="btn btn-success" type="button" data-bs-toggle="modal"
                                data-bs-target="#modalConfirmacion" onclick="prepararConfirmacion('guardar')">
                                Guardar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal de Confirmación -->
        <!-- Modal de Confirmación con Validación -->
        <div class="modal fade" id="modalConfirmacion" tabindex="-1" role="dialog"
            aria-labelledby="modalConfirmacionLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalConfirmacionLabel">Confirmación</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>¿Está seguro de que desea guardar esta cotización?</p>
                        <!-- Contenedor de mensajes de error -->
                        <div id="errorMessages" class="alert alert-danger d-none" role="alert">
                            <ul id="errorList"></ul>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button class="btn btn-primary" type="button" onclick="validarYGuardar()">Aceptar</button>
                    </div>
                </div>
            </div>
        </div>



        <!-- Script para manejar el envío y actualización de datos -->
        <script>
            // Obtener el campo de fecha
            const fechaCotizacionInput = document.getElementById('fechaCotizacion');

            // Obtener la fecha actual
            const fechaActual = new Date();

            // Formatear la fecha actual al formato YYYY-MM-DD
            const formatoFecha = (fecha) => {
                const year = fecha.getFullYear();
                const month = String(fecha.getMonth() + 1).padStart(2, '0'); // Mes comienza desde 0
                const day = String(fecha.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            };

            // Establecer la fecha mínima (una semana atrás) y la máxima (una semana adelante)
            const fechaMinima = new Date(fechaActual);
            fechaMinima.setDate(fechaActual.getDate() - 7);

            const fechaMaxima = new Date(fechaActual);
            fechaMaxima.setDate(fechaActual.getDate() + 7);

            // Asignar las restricciones de fecha al campo de entrada
            fechaCotizacionInput.min = formatoFecha(fechaMinima);
            fechaCotizacionInput.max = formatoFecha(fechaMaxima);

            // Establecer la fecha predeterminada como la fecha actual
            fechaCotizacionInput.value = formatoFecha(fechaActual);

            // Actualizar el nombre del cliente al seleccionar del desplegable
            function actualizarNombreCliente() {
                const selectElement = document.getElementById('nombreClienteSelect');
                const selectedOption = selectElement.options[selectElement.selectedIndex];
                const empresa = selectedOption.getAttribute('data-empresa');
                const nombre = selectedOption.getAttribute('data-nombre');
                document.getElementById('nombreCliente').value = empresa ? empresa : nombre;
            }

            // Tablas Modal y Envío de datos a servidor
            // Validacion antes de envio
            function validarYGuardar() {
                const errorMessages = [];
                const nombreCotizacion = document.getElementById('nombreCotizacion').value.trim();
                const nombreCliente = document.getElementById('nombreCliente').value.trim();
                const fechaCotizacion = document.getElementById('fechaCotizacion').value.trim();
                const detalleCotizacion = document.getElementById('detalleCotizacion').value.trim();
                const archivoPdf = document.getElementById('archivoPdf').files[0];

                // Validar campos requeridos
                if (!nombreCotizacion) errorMessages.push("El nombre de la cotización no puede estar vacío.");
                if (!nombreCliente) errorMessages.push("Debe seleccionar un cliente.");
                if (!fechaCotizacion) errorMessages.push("Debe seleccionar una fecha.");
                if (!detalleCotizacion) errorMessages.push("Debe ingresar los detalles de la cotización.");
                if (!archivoPdf) errorMessages.push("Debe adjuntar un archivo PDF.");

                // Mostrar errores si existen
                const errorContainer = document.getElementById('errorMessages');
                const errorList = document.getElementById('errorList');
                errorList.innerHTML = '';

                if (errorMessages.length > 0) {
                    errorMessages.forEach(msg => {
                        const li = document.createElement('li');
                        li.textContent = msg;
                        errorList.appendChild(li);
                    });
                    errorContainer.classList.remove('d-none');
                } else {
                    errorContainer.classList.add('d-none');
                    guardarDatos(); // Llama a la función que guarda los datos
                }
            }

            function cargarDatosMaterial(selectElement) {
                const selectedOption = selectElement.options[selectElement.selectedIndex];
                const row = selectElement.closest('tr');
                const unidadInput = row.querySelector('.unidad-medida');
                const valorInput = row.querySelector('.valor-unitario');
                unidadInput.value = selectedOption.getAttribute('data-unidad');
                valorInput.value = selectedOption.getAttribute('data-valor');
                calcularSubtotal(row.querySelector('.cantidad'));
            }

            function cargarDatosOficio(selectElement) {
                const selectedOption = selectElement.options[selectElement.selectedIndex];
                const row = selectElement.closest('tr');
                const valorInput = row.querySelector('.valor-oficio');
                valorInput.value = selectedOption.getAttribute('data-valor');
                calcularSubtotalOficio(row.querySelector('.cantidad-oficio'));
            }

            function calcularSubtotal(cantidadInput) {
                const row = cantidadInput.closest('tr');
                const cantidad = cantidadInput.value;
                const valor = row.querySelector('.valor-unitario').value;
                const subtotalInput = row.querySelector('.subtotal');
                subtotalInput.value = cantidad && valor ? cantidad * valor : '';
            }

            function calcularSubtotalOficio(cantidadInput) {
                const row = cantidadInput.closest('tr');
                const cantidad = cantidadInput.value;
                const valor = row.querySelector('.valor-oficio').value;
                const subtotalInput = row.querySelector('.subtotal-oficio');
                subtotalInput.value = cantidad && valor ? cantidad * valor : '';
            }

            function agregarFila(tableId) {
                const tableBody = document.getElementById(tableId);
                const newRow = tableBody.rows[0].cloneNode(true);
                newRow.querySelectorAll('input').forEach(input => input.value = '');
                tableBody.appendChild(newRow);
            }

            function eliminarFilasSeleccionadas(tableId) {
                const checkboxes = document.querySelectorAll(`#${tableId} .eliminar-checkbox:checked`);
                checkboxes.forEach(checkbox => checkbox.closest('tr').remove());
            }

            // Enviar datos del material al servidor
            function agregarMaterial() {
                const nombre = document.getElementById('nombreMaterial').value;
                const detalle = document.getElementById('detalleMaterial').value;
                const cantidad = document.getElementById('cantidadMaterial').value;
                const unidad_medida = document.getElementById('unidadMedidaMaterial').value;
                const valor = document.getElementById('valorMaterial').value;

                fetch('/agregar-material', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            nombre,
                            detalle,
                            cantidad,
                            unidad_medida,
                            valor
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        alert('Material agregado');
                        actualizarPDF();
                    });
            }

            // Enviar datos de mano de obra al servidor
            function agregarManoObra() {
                const nombre = document.getElementById('nombreOficio').value;
                const detalle = document.getElementById('detalleOficio').value;
                const cantidad = document.getElementById('cantidadOficio').value;
                const valor = document.getElementById('valorOficio').value;

                fetch('/agregar-mano-obra', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            nombre,
                            detalle,
                            cantidad,
                            valor
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        alert('Mano de obra agregada');
                        actualizarPDF();
                    });
            }

            // Actualizar el PDF después de agregar datos
            function actualizarPDF() {
                fetch('/generar-pdf')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('pdfFrame').src = '/cotizacion.pdf';
                        }
                    });
            }

            // Generar PDF basado en los datos del modal
            function generarPDF() {
                const materiales = [];
                const manoObra = [];

                document.querySelectorAll('#materiales-body tr').forEach(row => {
                    const nombre = row.querySelector('.material-select option:checked').textContent;
                    const cantidad = row.querySelector('.cantidad').value;
                    const unidad = row.querySelector('.unidad-medida').value;
                    const valor = row.querySelector('.valor-unitario').value;
                    const subtotal = row.querySelector('.subtotal').value;
                    materiales.push({
                        nombre,
                        cantidad,
                        unidad,
                        valor,
                        subtotal
                    });
                });

                document.querySelectorAll('#mano-obra-body tr').forEach(row => {
                    const nombre = row.querySelector('.oficio-select option:checked').textContent;
                    const cantidad = row.querySelector('.cantidad-oficio').value;
                    const numeroJornadas = row.querySelector('.numero-jornadas').value;
                    const valor = row.querySelector('.valor-oficio').value;
                    const subtotal = row.querySelector('.subtotal-oficio').value;
                    manoObra.push({
                        nombre,
                        cantidad,
                        numeroJornadas,
                        valor,
                        subtotal
                    });
                });

                const data = {
                    nombre_cotizacion: document.querySelector('input[placeholder="Ingrese nombre"]').value,
                    detalle: document.querySelector('textarea[placeholder="Ingrese los detalles"]').value,
                    cliente: document.getElementById('nombreCliente').value,
                    fecha: document.querySelector('input[type="date"]').value,
                    materiales: materiales,
                    mano_obra: manoObra
                };

                fetch('/generar-pdf', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(data)
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.text().then(text => {
                                console.error('Error del servidor:', text);
                                throw new Error('Error en la respuesta del servidor.');
                            });
                        }
                        return response.blob();
                    })
                    .then(blob => {
                        const url = window.URL.createObjectURL(blob);
                        window.open(url);
                    })
                    .catch(error => {
                        console.error('Error al generar el PDF:', error);
                        alert('Hubo un error al generar el PDF. Intente nuevamente.');
                    });
            }

            // Guardar los datos en la base de datos incluyendo el archivo PDF
            function guardarDatos() {
                const formData = new FormData();
                formData.append('nombre_cotizacion', document.getElementById('nombreCotizacion').value);
                formData.append('detalle', document.getElementById('detalleCotizacion').value);
                formData.append('cliente', document.getElementById('nombreCliente').value);
                formData.append('fecha', document.getElementById('fechaCotizacion').value);
                formData.append('archivo_pdf', document.getElementById('archivoPdf').files[0]);

                fetch('/guardar-cotizacion', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: formData
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Error en la respuesta del servidor.');
                        }
                        return response.json();
                    })
                    .then(data => {
                        alert('Cotización guardada exitosamente');
                        window.location.href = '/gestion_cotizaciones';
                    })
                    .catch(error => {
                        console.error('Error al guardar los datos:', error);
                        alert('Hubo un error al guardar los datos. Intente nuevamente.');
                    });
            }

            function validarCamposYGenerarPDF() {
                // Obtener los campos a validar
                const nombreCotizacion = document.getElementById('nombreCotizacion').value.trim();
                const nombreCliente = document.getElementById('nombreCliente').value.trim();
                const fechaCotizacion = document.getElementById('fechaCotizacion').value.trim();
                const detalleCotizacion = document.getElementById('detalleCotizacion').value.trim();

                // Validar que los campos no estén vacíos
                if (!nombreCotizacion) {
                    alert("El nombre de la cotización no puede estar vacío.");
                    return;
                }
                if (!nombreCliente) {
                    alert("Debe seleccionar un cliente.");
                    return;
                }
                if (!fechaCotizacion) {
                    alert("Debe seleccionar una fecha.");
                    return;
                }
                if (!detalleCotizacion) {
                    alert("Debe ingresar los detalles de la cotización.");
                    return;
                }

                // Generar el PDF si todos los campos son válidos
                generarPDF();

                // Cerrar el modal manualmente (Bootstrap 5)
                const modal = bootstrap.Modal.getInstance(document.getElementById('modal-1'));
                modal.hide();
            }

            function generarPDF() {
                const materiales = [];
                const manoObra = [];

                document.querySelectorAll('#materiales-body tr').forEach(row => {
                    const nombre = row.querySelector('.material-select option:checked').textContent;
                    const cantidad = row.querySelector('.cantidad').value;
                    const unidad = row.querySelector('.unidad-medida').value;
                    const valor = row.querySelector('.valor-unitario').value;
                    const subtotal = row.querySelector('.subtotal').value;
                    materiales.push({
                        nombre,
                        cantidad,
                        unidad,
                        valor,
                        subtotal
                    });
                });

                document.querySelectorAll('#mano-obra-body tr').forEach(row => {
                    const nombre = row.querySelector('.oficio-select option:checked').textContent;
                    const cantidad = row.querySelector('.cantidad-oficio').value;
                    const numeroJornadas = row.querySelector('.numero-jornadas').value;
                    const valor = row.querySelector('.valor-oficio').value;
                    const subtotal = row.querySelector('.subtotal-oficio').value;
                    manoObra.push({
                        nombre,
                        cantidad,
                        numeroJornadas,
                        valor,
                        subtotal
                    });
                });

                const data = {
                    nombre_cotizacion: document.querySelector('input[placeholder="Ingrese nombre"]').value,
                    detalle: document.querySelector('textarea[placeholder="Ingrese los detalles"]').value,
                    cliente: document.getElementById('nombreCliente').value,
                    fecha: document.querySelector('input[type="date"]').value,
                    materiales: materiales,
                    mano_obra: manoObra
                };

                fetch('/generar-pdf', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(data)
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.text().then(text => {
                                console.error('Error del servidor:', text);
                                throw new Error('Error en la respuesta del servidor.');
                            });
                        }
                        return response.blob();
                    })
                    .then(blob => {
                        const url = window.URL.createObjectURL(blob);
                        window.open(url);
                    })
                    .catch(error => {
                        console.error('Error al generar el PDF:', error);
                        alert('Hubo un error al generar el PDF. Intente nuevamente.');
                    });
            }
        </script>
    </header>
</x-app-layout>
