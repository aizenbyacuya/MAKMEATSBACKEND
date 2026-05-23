<!DOCTYPE html>
<html>
<head>
    <title>Editar Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #121212;
            color: #fff;
        }

        .container {
            margin-top: 40px;
            max-width: 600px;
        }

        h2 {
            color: #FFC107;
            margin-bottom: 20px;
        }

        .form-control {
            background-color: #1e1e1e;
            border: 1px solid #333;
            color: white;
        }

        .form-control:focus {
            background-color: #1e1e1e;
            color: white;
            border-color: #FFC107;
            box-shadow: none;
        }

        label {
            margin-top: 10px;
        }

        .btn-primary {
            background-color: #FFC107;
            color: black;
            border: none;
        }

        .btn-secondary {
            background-color: #555;
            border: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Editar Cliente</h2>

    <form action="{{ route('clientes.update', $cliente->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nombre</label>
        <input type="text" name="nombre" value="{{ $cliente->nombre }}" class="form-control" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ $cliente->email }}" class="form-control" required>

        <label>Teléfono</label>
        <input type="text" name="telefono" value="{{ $cliente->telefono }}" class="form-control" required>

        <label>Dirección</label>
        <input type="text" name="direccion" value="{{ $cliente->direccion }}" class="form-control" required>

        <br>

        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Volver</a>
    </form>

</div>

</body>
</html>