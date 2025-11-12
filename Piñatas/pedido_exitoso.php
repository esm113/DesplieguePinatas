<?php
session_start();
require_once('conexion.php');

if (!isset($_GET['id'])) {
    header('Location: TreD.php');
    exit;
}

$id_pedido = $_GET['id'];
$conexion = new Conexion();
$conexion->conectar();

// Obtener información del pedido
$sql = "SELECT p.*, u.nombre as cliente, pg.metodo_pago 
        FROM pedidos p 
        LEFT JOIN usuarios u ON p.id_usuario = u.id_usuario 
        LEFT JOIN pagos pg ON p.id_pedido = pg.id_pedido 
        WHERE p.id_pedido = ?";
$stmt = $conexion->enlace->prepare($sql);
$stmt->bind_param("i", $id_pedido);
$stmt->execute();
$pedido = $stmt->get_result()->fetch_assoc();

// Obtener detalles del pedido
$sql_detalles = "SELECT dp.*, pr.nombre 
                 FROM detalle_pedido dp 
                 JOIN productos pr ON dp.id_producto = pr.id_producto 
                 WHERE dp.id_pedido = ?";
$stmt_detalles = $conexion->enlace->prepare($sql_detalles);
$stmt_detalles->bind_param("i", $id_pedido);
$stmt_detalles->execute();
$detalles = $stmt_detalles->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido Exitoso</title>
    <?php include('cabecera.php'); ?>
</head>
<body>
    <?php include('menu.php'); ?>

    <div class="container mt-4 mb-5">
        <div class="card shadow">
            <div class="card-header bg-success text-white text-center">
                <h2 class="mb-0"><i class="fas fa-check-circle"></i> ¡Pedido Realizado Exitosamente!</h2>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4>Información del Pedido</h4>
                        <p><strong>Número de Pedido:</strong> #<?php echo $pedido['id_pedido']; ?></p>
                        <p><strong>Fecha:</strong> <?php echo $pedido['fecha']; ?></p>
                        <p><strong>Total:</strong> $<?php echo number_format($pedido['total'], 2); ?></p>
                        <p><strong>Método de Pago:</strong> <?php echo ucfirst($pedido['metodo_pago']); ?></p>
                        <p><strong>Estado:</strong> <span class="badge bg-warning"><?php echo ucfirst($pedido['estado']); ?></span></p>
                    </div>
                </div>

                <h4 class="mt-4">Productos del Pedido</h4>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio Unitario</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($detalle = $detalles->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($detalle['nombre']); ?></td>
                                    <td><?php echo $detalle['cantidad']; ?></td>
                                    <td>$<?php echo number_format($detalle['precio'], 2); ?></td>
                                    <td>$<?php echo number_format($detalle['precio'] * $detalle['cantidad'], 2); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <div class="text-center mt-4">
                    <a href="TreD.php" class="btn btn-primary">Seguir Comprando</a>
                    <a href="index.php" class="btn btn-outline-secondary">Volver al Inicio</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>