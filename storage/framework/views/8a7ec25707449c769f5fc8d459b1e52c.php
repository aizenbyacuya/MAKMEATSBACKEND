<!DOCTYPE html>
<html>
<head>
    <title>Despachos</title>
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

        .btn-danger { background-color: #B71C1C; border: none; }
        .btn-info { background-color: #0288D1; border: none; color: white; }

        .alert-success {
            background-color: #2e7d32;
            color: white;
        }

        .pedido-item {
            padding: 2px 0;
            border-bottom: 1px solid #333;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Lista de Despachos 🚚</h2>
    <a href="/crear-despacho" class="btn btn-warning mb-3">
    ➕ Nuevo despacho
    </a>
    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Fecha</th>
                <th>Pedidos</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
        <?php $__currentLoopData = $despachos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($d->id); ?></td>
                <td><?php echo e($d->codigo); ?></td>
                <td><?php echo e($d->fecha); ?></td>

                <td>
                    <?php $__currentLoopData = $d->pedidos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="pedido-item">
                            #<?php echo e($p->id); ?> (<?php echo e($p->estado); ?>)
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </td>

                <td>
                    <!-- VER -->
                    <a href="/despachos/<?php echo e($d->id); ?>" class="btn btn-info btn-sm">
                        Ver 👁
                    </a>

                    <!-- ELIMINAR -->
                    <form action="/despachos/<?php echo e($d->id); ?>" method="POST" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>

                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Eliminar despacho?')">
                            Eliminar
                        </button>
                    </form>

                    <form action="/despachos/<?php echo e($d->id); ?>/entregar" method="POST" style="display:inline;">
                        <?php echo csrf_field(); ?>

                    <button class="btn btn-success btn-sm">
                        Entregado 🚚
                    </button>
</form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>

    </table>

</div>

</body>
</html><?php /**PATH C:\laragon\www\makmeatsORI\resources\views/despachos/index.blade.php ENDPATH**/ ?>