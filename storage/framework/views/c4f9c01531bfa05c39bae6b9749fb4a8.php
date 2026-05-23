<!DOCTYPE html>
<html>
<head>
    <title>Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #121212;
            color: #fff;
        }

        .container {
            margin-top: 30px;
        }

        h2 {
            color: #FFC107;
        }

        .btn-primary {
            background-color: #FF2D2D;
            border: none;
        }

        .btn-warning {
            background-color: #FFC107;
            border: none;
            color: black;
        }

        .btn-danger {
            background-color: #B71C1C;
            border: none;
        }

        table {
            background-color: #1e1e1e;
        }

        th {
            color: #FFC107;
        }

        td {
            color: #fff;
        }

        .alert-success {
            background-color: #2e7d32;
            color: white;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Clientes</h2>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <a href="<?php echo e(route('clientes.create')); ?>" class="btn btn-primary mb-3">Nuevo Cliente</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cliente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($cliente->id); ?></td>
                <td><?php echo e($cliente->nombre); ?></td>
                <td><?php echo e($cliente->email); ?></td>
                <td><?php echo e($cliente->telefono); ?></td>
                <td><?php echo e($cliente->direccion); ?></td>
                <td>
                    <a href="<?php echo e(route('clientes.edit', $cliente->id)); ?>" class="btn btn-warning btn-sm">Editar</a>

                    <form action="<?php echo e(route('clientes.destroy', $cliente->id)); ?>" method="POST" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

</div>

</body>
</html><?php /**PATH C:\laragon\www\makmeatsORI\resources\views/clientes/index.blade.php ENDPATH**/ ?>