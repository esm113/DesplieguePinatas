<?php
// eliminar.php - versión corregida

if (isset($_POST['id_producto'])) {
    require_once('Producto.php');

    $p = new Producto();
    // Sanitizar y convertir a entero por seguridad
    $p->id_producto = (int) $_POST['id_producto'];

    $res = $p->eliminar();

    if ($res) {
        header('Location: consulta.php?m=2'); // Eliminación correcta
        exit;
    } else {
        header('Location: consulta.php?m=3'); // Eliminación fallida
        exit;
    }
} else {
    // Si se accede sin POST, redirige a consulta
    header('Location: consulta.php');
    exit;
}
?>
