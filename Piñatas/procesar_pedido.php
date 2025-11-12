<?php
session_start();
require_once('conexion.php');

if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    $_SESSION['error'] = "El carrito está vacío";
    header('Location: carrito.php');
    exit;
}

// En un sistema real, aquí obtendrías el ID del usuario logueado
// Por ahora usaremos un usuario por defecto o pediremos datos
$id_usuario = 1; // Cambiar por el ID del usuario logueado

try {
    $conexion = new Conexion();
    $conexion->conectar();
    
    // Calcular total
    $total = 0;
    foreach ($_SESSION['carrito'] as $item) {
        $total += $item['precio'] * $item['cantidad'];
    }
    
    // 1. Insertar pedido
    $sql_pedido = "INSERT INTO pedidos (id_usuario, total, estado) VALUES (?, ?, 'pendiente')";
    $stmt_pedido = $conexion->enlace->prepare($sql_pedido);
    $stmt_pedido->bind_param("id", $id_usuario, $total);
    $stmt_pedido->execute();
    $id_pedido = $conexion->enlace->insert_id;
    
    // 2. Insertar detalles del pedido
    $sql_detalle = "INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio) VALUES (?, ?, ?, ?)";
    $stmt_detalle = $conexion->enlace->prepare($sql_detalle);
    
    foreach ($_SESSION['carrito'] as $item) {
        $stmt_detalle->bind_param("iiid", $id_pedido, $item['id_producto'], $item['cantidad'], $item['precio']);
        $stmt_detalle->execute();
        
        // 3. Actualizar stock (opcional)
        $sql_update_stock = "UPDATE productos SET stock = stock - ? WHERE id_producto = ?";
        $stmt_stock = $conexion->enlace->prepare($sql_update_stock);
        $stmt_stock->bind_param("ii", $item['cantidad'], $item['id_producto']);
        $stmt_stock->execute();
    }
    
    // 4. Insertar pago
    $metodo_pago = $_POST['metodo_pago'] ?? 'efectivo';
    $sql_pago = "INSERT INTO pagos (id_pedido, monto, metodo_pago) VALUES (?, ?, ?)";
    $stmt_pago = $conexion->enlace->prepare($sql_pago);
    $stmt_pago->bind_param("ids", $id_pedido, $total, $metodo_pago);
    $stmt_pago->execute();
    
    // Limpiar carrito
    unset($_SESSION['carrito']);
    
    $_SESSION['success'] = "Pedido procesado exitosamente. Número de pedido: #" . $id_pedido;
    header('Location: pedido_exitoso.php?id=' . $id_pedido);
    exit;
    
} catch (Exception $e) {
    $_SESSION['error'] = "Error al procesar el pedido: " . $e->getMessage();
    header('Location: carrito.php');
    exit;
}
?>