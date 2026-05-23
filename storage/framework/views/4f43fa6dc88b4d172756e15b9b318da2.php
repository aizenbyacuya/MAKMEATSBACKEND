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

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- BUSCADOR -->
    <form method="GET" action="/productos" class="mb-3">
        <div class="input-group">
            <input type="text" name="buscar" class="form-control" placeholder="Buscar producto..." value="<?php echo e($buscar ?? ''); ?>">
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

        <?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($producto->id); ?></td>
            <td><?php echo e($producto->nombre); ?></td>
            <td>$<?php echo e($producto->precio); ?></td>
            <td><?php echo e($producto->stock); ?></td>
            <td>
                <a href="/productos/<?php echo e($producto->id); ?>/edit" class="btn btn-warning btn-sm">Editar</a>

                <form action="/productos/<?php echo e($producto->id); ?>" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este producto?')">
                        Eliminar
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>

</div>

</body>
</html><?php /**PATH C:\laragon\www\makmeatsORI\resources\views/productos/index.blade.php ENDPATH**/ ?>