<!DOCTYPE html>
<html>
<head>
    <title>Pedidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #121212; color: #fff; }
        .container { margin-top: 30px; }
        h2 { color: #FFC107; }

        table { background-color: #1e1e1e; }

        /* 🔥 ENCABEZADOS MÁS VISIBLES */
        th {
            color: #FFC107;
            font-size: 16px;
            text-transform: uppercase;
        }

        td { color: white; }

        .btn-primary { background-color: #FF2D2D; border: none; }
        .btn-warning { background-color: #FFC107; color: black; border: none; }
        .btn-danger { background-color: #B71C1C; border: none; }

        .alert-success {
            background-color: #2e7d32;
            color: white;
        }

        /* 🔥 LISTA DE PRODUCTOS */
        .producto-item {
            
            /*padding: 2px px;*/
            padding: 2px 0;
            border-bottom: 1px solid #333;



            margin-bottom: 4px;
            border-radius: 5px;
        }

        /* 🔥 TOTAL RESALTADO */
        .total {
            color: #00e676;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Pedidos</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('pedidos.create') }}" class="btn btn-primary mb-3">
        Nuevo Pedido
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Cantidad</th>
                <th>Productos</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
        @foreach($pedidos as $pedido)
        <tr>
            <td>{{ $pedido->id }}</td>

            <td>{{ $pedido->cliente->nombre }}</td>

            <td>{{ $pedido->fecha }}</td>

            <!-- CANTIDAD TOTAL -->
            <td>
                @php
                    $totalCantidad = 0;
                    foreach ($pedido->productos as $producto) {
                        $totalCantidad += $producto->pivot->cantidad;
                    }
                @endphp
                {{ $totalCantidad }}
            </td>

            <!-- PRODUCTOS (SOLO NOMBRE + CANTIDAD) -->
            <td>
                @foreach($pedido->productos as $producto)
                    <div class="producto-item">
                        {{ $producto->nombre }} (x{{ $producto->pivot->cantidad }})
                    </div>
                @endforeach
            </td>

            <!-- TOTAL SIN S/. -->
            <td class="total">
                $ {{ number_format($pedido->total, 2) }}
            </td>

            <td>{{ $pedido->estado }}</td>

            <td>
                <a href="{{ route('pedidos.edit', $pedido->id) }}" class="btn btn-warning btn-sm">
                    Editar
                </a>

                <form action="{{ route('pedidos.destroy', $pedido->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">
                        Eliminar
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
        </tbody>

    </table>

</div>

</body>
</html>