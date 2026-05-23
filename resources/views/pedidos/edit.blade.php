<!DOCTYPE html>
<html>
<head>
    <title>Editar Pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #121212; color: #fff; }

        .container {
            margin-top: 30px;
            max-width: 600px;
        }

        h2 {
            color: #FFC107;
        }

        .seccion-titulo {
            background-color: #ff6a07;
            color: black;
            padding: 8px;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 20px;
        }

        .producto-item {
            background-color: #1e1e1e;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        input, select {
            background-color: #1e1e1e;
            color: white;
            border: 1px solid #333;
        }

        .btn-primary {
            background-color: #ff2407;
            color: black;
            border: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Editar Pedido</h2>

    <form method="POST" action="{{ route('pedidos.update', $pedido->id) }}">
        @csrf
        @method('PUT')

        <!-- CLIENTE -->
        <div class="seccion-titulo">Cliente</div>

        <select name="cliente_id" class="form-control mt-2">
            @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}"
                    {{ $cliente->id == $pedido->cliente_id ? 'selected' : '' }}>
                    {{ $cliente->nombre }}
                </option>
            @endforeach
        </select>

        <!-- PRODUCTOS -->
        <div class="seccion-titulo">Productos</div>

        @foreach($productos as $producto)
            @php
                $prodPedido = $pedido->productos->firstWhere('id', $producto->id);
            @endphp

            <div class="producto-item">
                <span>{{ $producto->nombre }}</span>

                <input 
                    type="number"
                    name="productos[{{ $producto->id }}]"
                    min="0"
                    value="{{ $prodPedido ? $prodPedido->pivot->cantidad : 0 }}"
                    style="width:80px;"
                >
            </div>
        @endforeach

        <!-- ESTADO -->
        <div class="seccion-titulo">Estado</div>

        <select name="estado" class="form-control mt-2">
            <option value="pendiente" {{ $pedido->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="completado" {{ $pedido->estado == 'completado' ? 'selected' : '' }}>Completado</option>
            <option value="cancelado" {{ $pedido->estado == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
        </select>

        <br>

        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Volver</a>

    </form>

</div>

</body>
</html>