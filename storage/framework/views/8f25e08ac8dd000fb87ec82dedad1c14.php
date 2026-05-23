<!DOCTYPE html>
<html>
<head>
    <title>Crear Despacho</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #121212; color: #fff; }
        .container { margin-top: 30px; }
        h2 { color: #FFC107; }

        .card {
            background-color: #1e1e1e;
            padding: 20px;
            border-radius: 10px;
        }

        .form-check {
            padding: 8px;
            border-bottom: 1px solid #333;
        }

        .btn-primary {
            background-color: #FFC107;
            border: none;
            color: black;
        }

        .btn-secondary {
            background-color: #555;
            border: none;
        }

        .alert-danger {
            background-color: #B71C1C;
            color: white;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Crear Despacho 🚚</h2>

    
    <?php if(session('error')): ?>
        <div class="alert alert-danger">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <div class="card">

        <form method="POST" action="/guardar-despacho">
            <?php echo csrf_field(); ?>

            <h5>Selecciona pedidos:</h5>

            <?php $__empty_1 = true; $__currentLoopData = $pedidos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pedido): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="form-check">
                    <input type="checkbox" name="pedidos[]" value="<?php echo e($pedido->id); ?>">
                    Pedido #<?php echo e($pedido->id); ?> (<?php echo e($pedido->estado); ?>)
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p>No hay pedidos pendientes</p>
            <?php endif; ?>

            <br>

            <button type="submit" class="btn btn-primary">
                Crear despacho
            </button>

            <a href="/despachos" class="btn btn-secondary">
                Volver
            </a>

        </form>

    </div>

</div>

</body>
</html><?php /**PATH C:\laragon\www\makmeatsORI\resources\views/despachos/crear.blade.php ENDPATH**/ ?>