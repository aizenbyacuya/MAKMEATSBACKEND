<!DOCTYPE html>
<html>
<head>
    <title>Crear Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #121212; color: #fff; }

        .container { margin-top: 40px; max-width: 600px; }

        h2 { color: #FFC107; margin-bottom: 20px; }

        .form-control {
            background-color: #1e1e1e;
            border: 1px solid #333;
            color: white;
        }

        .form-control:focus {
            background-color: #1e1e1e;
            border-color: #FFC107;
            color: white;
            box-shadow: none;
        }

        .btn-success {
            background-color: #FF2D2D;
            border: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Crear Producto</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/productos" method="POST">
        @csrf

        <label>Nombre</label>
        <input class="form-control mb-2" type="text" name="nombre" required>

        <label>Precio</label>
        <input class="form-control mb-2" type="number" name="precio" step="0.01" required>

        <label>Stock</label>
        <input class="form-control mb-2" type="number" name="stock" required>

        <br>

        <button class="btn btn-success">Guardar</button>
        <a href="/productos" class="btn btn-secondary">Volver</a>
    </form>

</div>

</body>
</html>