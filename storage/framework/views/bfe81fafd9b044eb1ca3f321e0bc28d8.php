<!DOCTYPE html>
<html>
<head>
    <title>Crear Cliente</title>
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
            background-color: #FF2D2D;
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

    <h2>Crear Cliente</h2>

    <form action="<?php echo e(route('clientes.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" required>

        <label>Email</label>
        <input type="email" name="email" class="form-control" required>

        <label>Teléfono</label>
        <input type="text" name="telefono" class="form-control" required>

        <label>Dirección</label>
        <input type="text" name="direccion" class="form-control" required>

        <br>

        <button class="btn btn-primary">Guardar</button>
        <a href="<?php echo e(route('clientes.index')); ?>" class="btn btn-secondary">Volver</a>
    </form>

</div>

</body>
</html><?php /**PATH C:\laragon\www\makmeatsORI\resources\views/clientes/create.blade.php ENDPATH**/ ?>