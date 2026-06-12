<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h1 {
            font-size: 18px;
            color: #F59E0B;
            border-bottom: 2px solid #F59E0B;
            padding-bottom: 8px;
        }

        .meta {
            margin-bottom: 15px;
            font-size: 11px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        thead tr {
            background-color: #F59E0B;
            color: white;
        }

        th,
        td {
            padding: 6px 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .total {
            text-align: right;
            margin-top: 10px;
            font-weight: bold;
            font-size: 13px;
        }
    </style>
</head>

<body>
    <h1>Reporte de Entregas</h1>

    <div class="meta">
        Generado el: {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Cantidad</th>
                <th>Precio unitario</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($entregas as $entrega)
                <tr>
                    <td>{{ $entrega->id }}</td>
                    <td>{{ $entrega->periodo->cliente->nombre ?? 'N/A' }}</td>
                    <td>{{ $entrega->fecha->format('d/m/Y') }}</td>
                    <td>{{ $entrega->cantidad }}</td>
                    <td>$ {{ number_format($entrega->precio_unitario, 0, ',', '.') }}</td>
                    <td>$ {{ number_format($entrega->total, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total general: $ {{ number_format($entregas->sum('total'), 0, ',', '.') }}
    </div>
</body>

</html>
