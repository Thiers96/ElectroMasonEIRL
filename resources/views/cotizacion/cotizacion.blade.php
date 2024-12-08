<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Cotización - {{ $nombre_cotizacion }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>

<body>
    <h1>Electromason EIRL</h1>
    <p><strong>Fecha:</strong> {{ $fecha }}</p>
    <p><strong>Cliente:</strong> {{ $cliente }}</p>
    <p><strong>Detalle:</strong> {{ $detalle }}</p>
    <h3>Materiales</h3>
    <table>
        <thead>
            <tr>
                <th>Cantidad</th>
                <th>Descripción</th>
                <th>Unidad</th>
                <th>Valor Unitario</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($materiales as $material)
                <tr>
                    <td>{{ $material['cantidad'] }}</td>
                    <td>{{ $material['nombre'] }}</td>
                    <td>{{ $material['unidad'] }}</td>
                    <td class="text-right">${{ number_format($material['valor'], 0) }}</td>
                    <td class="text-right">${{ number_format($material['subtotal'], 0) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Mano de Obra</h3>
    <table>
        <thead>
            <tr>
                <th>Cantidad</th>
                <th>Número de Jornadas</th>
                <th>Descripción</th>
                <th>Valor Unitario</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mano_obra as $obra)
                <tr>
                    <td>{{ $obra['cantidad'] }}</td>
                    <td>{{ $obra['numeroJornadas'] }}</td>
                    <td>{{ $obra['nombre'] }}</td>
                    <td class="text-right">${{ number_format($obra['valor'], 0) }}</td>
                    <td class="text-right">${{ number_format($obra['subtotal'], 0) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Resumen de Costos</h3>
    <table>
        <tr>
            <td>Subtotal</td>
            <td class="text-right">${{ number_format($subtotal, 0) }}</td>
        </tr>
        <tr>
            <td>IVA (19%)</td>
            <td class="text-right">${{ number_format($iva, 0) }}</td>
        </tr>
        <tr>
            <td><strong>Total</strong></td>
            <td class="text-right"><strong>${{ number_format($total, 0) }}</strong></td>
        </tr>
    </table>
</body>

</html>
