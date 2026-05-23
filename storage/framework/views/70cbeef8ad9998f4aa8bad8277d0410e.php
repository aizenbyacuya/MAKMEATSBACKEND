<!DOCTYPE html>
<html>
<head>
    <title>Crear Pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #121212; color: #fff; }
        .container { margin-top: 30px; max-width: 800px; }
        h2 { color: #FFC107; }

        .form-control, select {
            background-color: #1e1e1e;
            border: 1px solid #333;
            color: white;
        }

        .form-control:focus {
            border-color: #FFC107;
            box-shadow: none;
        }

        .producto-box {
            background: #1e1e1e;
            padding: 12px 20px;
            margin-bottom: 8px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cant-input {
            max-width: 100px;
        }

        .btn-success {
            background-color: #FF2D2D;
            border: none;
        }
        .btn-success:hover {
            background-color: #cc2424;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Crear Pedido</h2>

    <form action="<?php echo e(route('pedidos.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <div class="mb-4">
            <label class="form-label">Cliente</label>
            <select name="cliente_id" class="form-control" required>
                <option value="">-- Selecciona un cliente --</option>
                <?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cliente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cliente->id); ?>"><?php echo e($cliente->nombre); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <h4 class="mb-3">Productos</h4>

        <?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="producto-box">
                <span><?php echo e($producto->nombre); ?> <small class="text-muted">($<?php echo e(number_format($producto->precio, 2)); ?>)</small></span>
                
                <input 
                    type="number" 
                    name="productos[<?php echo e($producto->id); ?>]" 
                    class="form-control cant-input"
                    min="0"
                    placeholder="Cant.">
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div class="mt-4">
            <button type="submit" class="btn btn-success">Guardar Pedido</button>
            <a href="<?php echo e(route('pedidos.index')); ?>" class="btn btn-secondary">Volver</a>
        </div>

    </form>

</div>

</body>
</html><?php /**PATH C:\laragon\www\makmeatsORI\resources\views/pedidos/create.blade.php ENDPATH**/ ?>