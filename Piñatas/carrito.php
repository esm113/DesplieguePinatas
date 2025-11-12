<?php
session_start();

// Procesar acciones del carrito
if (isset($_GET['accion'])) {
    switch ($_GET['accion']) {
        case 'actualizar':
            if (isset($_POST['cantidad']) && isset($_GET['index'])) {
                $index = $_GET['index'];
                $nueva_cantidad = intval($_POST['cantidad']);
                
                if ($nueva_cantidad > 0 && isset($_SESSION['carrito'][$index])) {
                    $_SESSION['carrito'][$index]['cantidad'] = $nueva_cantidad;
                }
            }
            break;
            
        case 'eliminar':
            if (isset($_GET['index'])) {
                $index = $_GET['index'];
                if (isset($_SESSION['carrito'][$index])) {
                    array_splice($_SESSION['carrito'], $index, 1);
                }
            }
            break;
            
        case 'vaciar':
            unset($_SESSION['carrito']);
            break;
    }
    
    header('Location: carrito.php');
    exit;
}

$carrito = $_SESSION['carrito'] ?? [];
$total = 0;

foreach ($carrito as $item) {
    $total += $item['precio'] * $item['cantidad'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
    <?php include('cabecera.php'); ?>
    <style>
        .input-cantidad {
            width: 60px;
            text-align: center;
            font-weight: bold;
        }
        
        .btn-cantidad {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }
    </style>
</head>
<body>
    <?php include('menu.php'); ?>

    <div class="container mt-4 mb-5">

        <!-- Mostrar mensajes -->
        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (empty($carrito)): ?>
            <div class="carrito-vacio text-center py-5">
                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">Tu carrito está vacío</h4>
                <p class="text-muted">Agrega algunos productos para continuar</p>
                <a href="TresD.php" class="btn btn-primary">Ver Productos</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Producto</th>
                            <th>Precio Unitario</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($carrito as $index => $item): ?>
                            <?php $subtotal = $item['precio'] * $item['cantidad']; ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($item['nombre']); ?></strong>
                                </td>
                                <td>$<?php echo number_format($item['precio'], 2); ?></td>
                                <td>
                                    <form action="carrito.php?accion=actualizar&index=<?php echo $index; ?>" method="POST" >
                                        <button type="button" class="btn btn-outline-secondary btn-sm btn-cantidad" 
                                                onclick="cambiarCantidad(<?php echo $index; ?>, -1)">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="number" name="cantidad" 
                                               class="form-control input-cantidad" 
                                               value="<?php echo $item['cantidad']; ?>" 
                                               min="1" 
                                               onchange="this.form.submit()">
                                        <button type="button" class="btn btn-outline-secondary btn-sm btn-cantidad" 
                                                onclick="cambiarCantidad(<?php echo $index; ?>, 1)">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </form>
                                </td>
                                <td>$<?php echo number_format($subtotal, 2); ?></td>
                                <td>
                                    <a href="carrito.php?accion=eliminar&index=<?php echo $index; ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Formulario de pago -->
            <div class="total-section mt-4">
                <div class="row">
                    <div class="col-md-6">
                        <a href="TresD.php" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left"></i> Seguir Comprando
                        </a>
                        <a href="carrito.php?accion=vaciar" 
                           class="btn btn-outline-danger"
                           onclick="return confirm('¿Estás seguro de vaciar el carrito?')">
                            <i class="fas fa-trash"></i> Vaciar Carrito
                        </a>
                    </div>
                    <div class="col-md-6">
                        <form action="procesar_pedido.php" method="POST">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Información de Pago</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Método de Pago:</label>
                                        <select name="metodo_pago" class="form-select" required>
                                            <option value="efectivo">Efectivo</option>
                                            <option value="transferencia">Transferencia</option>
                                            <option value="tarjeta">Tarjeta</option>
                                        </select>
                                    </div>
                                    <div class="text-end">
                                        <h4>Total: $<?php echo number_format($total, 2); ?></h4>
                                        <button type="submit" class="btn btn-success btn-lg mt-2">
                                            <i class="fas fa-credit-card"></i> Proceder al Pago
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function cambiarCantidad(index, cambio) {
            const form = document.querySelector(`form[action*="index=${index}"]`);
            const input = form.querySelector('input[name="cantidad"]');
            let nuevaCantidad = parseInt(input.value) + cambio;
            
            if (nuevaCantidad < 1) nuevaCantidad = 1;
            
            input.value = nuevaCantidad;
            form.submit();
        }
    </script>
</body>
</html>