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
    <h1>Reporte de Pagos</h1>

    <div class="meta">
        Generado el: {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Valor recibido</th>
                <th>Saldo pendiente</th>
                <th>Cerro periodo</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pagos as $pago)
                <tr>
                    <td>{{ $pago->id }}</td>
                    <td>{{ $pago->periodo->cliente->nombre ?? 'N/A' }}</td>
                    <td>{{ $pago->fecha->format('d/m/Y') }}</td>
                    <td>$ {{ number_format($pago->valor_recibido, 0, ',', '.') }}</td>
                    <td>$ {{ number_format($pago->saldo_pendiente, 0, ',', '.') }}</td>
                    <td>{{ $pago->cierra_periodo ? 'Si' : 'No' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total recibido: $ {{ number_format($pagos->sum('valor_recibido'), 0, ',', '.') }}
    </div>
</body>

</html>
