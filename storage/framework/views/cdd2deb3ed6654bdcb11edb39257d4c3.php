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

    <p><strong>Código:</strong> <?php echo e($despacho->codigo); ?></p>
    <p><strong>Fecha:</strong> <?php echo e($despacho->fecha); ?></p>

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
        <?php $__currentLoopData = $despacho->pedidos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pedido): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td>#<?php echo e($pedido->id); ?></td>

                <td>
                    <?php echo e($pedido->cliente->nombre ?? 'Sin cliente'); ?>

                </td>

                <td><?php echo e($pedido->estado); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <a href="/despachos" class="btn btn-secondary">
        ⬅ Volver
    </a>

</div>

</body>
</html><?php /**PATH C:\laragon\www\makmeatsORI\resources\views/despachos/show.blade.php ENDPATH**/ ?>