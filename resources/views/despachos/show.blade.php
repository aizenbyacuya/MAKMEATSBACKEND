<!DOCTYPE html>
<html>
<head>
    <title>Detalle Despacho</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #121212; color: #fff; }
        .container { margin-top: 30px; }
        h2 { color: #FFC107; }

        table { background-color: #1e1e1e; }

        th {
            color: #FFC107;
            font-size: 16px;
            text-transform: uppercase;
        }

        td { color: white; }

        .btn-secondary {
            background-color: #444;
            border: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Detalle del Despacho 🚚</h2>

    <p><strong>Código:</strong> {{ $despacho->codigo }}</p>
    <p><strong>Fecha:</strong> {{ $despacho->fecha }}</p>

    <h4>Pedidos</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID Pedido</th>
                <th>Cliente</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>
        @foreach($despacho->pedidos as $pedido)
            <tr>
                <td>#{{ $pedido->id }}</td>

                <td>
                    {{ $pedido->cliente->nombre ?? 'Sin cliente' }}
                </td>

                <td>{{ $pedido->estado }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <a href="/despachos" class="btn btn-secondary">
        ⬅ Volver
    </a>

</div>

</body>
</html>