<!DOCTYPE html>
<html>
<head>
    <title>Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #121212; color: #fff; }

        .container { margin-top: 30px; }

        h2 { color: #FFC107; }

        .form-control {
            background-color: #1e1e1e;
            border: 1px solid #333;
            color: white;
        }

        .btn-dark { background-color: #FF2D2D; border: none; }

        .btn-secondary { background-color: #555; border: none; }

        .btn-primary { background-color: #FF2D2D; border: none; }

        .btn-warning { background-color: #FFC107; color: black; border: none; }

        .btn-danger { background-color: #B71C1C; border: none; }

        table { background-color: #1e1e1e; }

        th { color: #FFC107; }

        td { color: white; }

        .alert-success {
            background-color: #2e7d32;
            color: white;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Productos</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- BUSCADOR -->
    <form method="GET" action="/productos" class="mb-3">
        <div class="input-group">
            <input type="text" name="buscar" class="form-control" placeholder="Buscar producto..." value="{{ $buscar ?? '' }}">
            <button class="btn btn-dark">Buscar</button>
            <a href="/productos" class="btn btn-secondary">Limpiar</a>
        </div>
    </form>

    <a href="/productos/create" class="btn btn-primary mb-3">Nuevo Producto</a>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>

        @foreach ($productos as $producto)
        <tr>
            <td>{{ $producto->id }}</td>
            <td>{{ $producto->nombre }}</td>
            <td>${{ $producto->precio }}</td>
            <td>{{ $producto->stock }}</td>
            <td>
                <a href="/productos/{{ $producto->id }}/edit" class="btn btn-warning btn-sm">Editar</a>

                <form action="/productos/{{ $producto->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este producto?')">
                        Eliminar
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

</div>

</body>
</html>