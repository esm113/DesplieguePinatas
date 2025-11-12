<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar que todos los campos necesarios estén presentes
    if (!isset($_POST['id_producto']) || !isset($_POST['nombre']) || !isset($_POST['precio'])) {
        $_SESSION['error'] = "Datos del producto incompletos";
        header('Location: TresD.php');
        exit;
    }
    
    $id_producto = $_POST['id_producto'];
    $nombre = $_POST['nombre'];
    $precio = floatval($_POST['precio']);
    
    // Inicializar carrito si no existe
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }
    
    // Verificar si el producto ya está en el carrito
    $producto_existente = false;
    foreach ($_SESSION['carrito'] as &$item) {
        if ($item['id_producto'] == $id_producto) {
            $item['cantidad'] += 1;
            $producto_existente = true;
            break;
        }
    }
    
    // Si no existe, agregarlo
    if (!$producto_existente) {
        $_SESSION['carrito'][] = [
            'id_producto' => $id_producto,
            'nombre' => $nombre,
            'precio' => $precio,
            'cantidad' => 1
        ];
    }
    
    // Redirigir de vuelta con mensaje de éxito
    $_SESSION['mensaje'] = "'$nombre' agregado al carrito";
    header('Location: TresD.php');
    exit;
} else {
    // Si alguien intenta acceder directamente sin POST
    $_SESSION['error'] = "Acceso no válido";
    header('Location: TresD.php');
    exit;
}
?>