<x-app-layout>
    <div class="container">
        <h1 class="text-white">Historial de Consultas</h1>
        <div class="d-flex mb-3">
            <input type="text" class="form-control me-2" placeholder="Ingrese nombre de la consulta">
            <button class="btn btn-primary text-white me-2">Buscar</button>
            <button class="btn btn-success text-white">Crear Nueva Consulta</button>
            <button class="btn btn-danger text-white ms-2">Eliminar</button>
        </div>

        <table class="table text-white block mt-1 w-full">
            <thead>
                <tr>
                    <th>Nombre Consulta</th>
                    <th>Detalle</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Seleccionar</th>
                </tr>
            </thead>
            <tbody>
                @foreach (range(1, 7) as $i)
                    <tr>
                        <td>Consulta {{ $i }}</td>
                        <td>[Detalles de la Consulta]</td>
                        <td>[dd/mm/aaaa]</td>
                        <td><span class="badge bg-primary text-white">Pendiente</span></td>
                        <td><input type="checkbox"></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Modal de confirmación --}}
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content text-white bg-dark">
                    <div class="modal-body text-center">
                        <p>¿Desea eliminar las consultas seleccionadas?</p>
                        <button type="button" class="btn btn-primary text-white">Aceptar</button>
                        <button type="button" class="btn btn-secondary text-white"
                            data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.querySelector('.btn-danger').addEventListener('click', function () {
            var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            deleteModal.show();
        });
    </script><script>
    document.querySelector('.btn-danger').addEventListener('click', function () {
        var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    });
</script>
</x-app-layout>


