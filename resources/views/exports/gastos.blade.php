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
    <h1>Reporte de Gastos</h1>

    <div class="meta">
        Generado el: {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Categoria</th>
                <th>Concepto</th>
                <th>Valor</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($gastos as $gasto)
                <tr>
                    <td>{{ $gasto->id }}</td>
                    <td>{{ $gasto->periodo->cliente->nombre ?? 'N/A' }}</td>
                    <td>{{ $gasto->fecha->format('d/m/Y') }}</td>
                    <td>{{ \App\Models\Gasto::CATEGORIAS[$gasto->categoria] ?? $gasto->categoria }}</td>
                    <td>{{ $gasto->concepto }}</td>
                    <td>$ {{ number_format($gasto->valor, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total gastos: $ {{ number_format($gastos->sum('valor'), 0, ',', '.') }}
    </div>
</body>

</html>
