<?php
require_once('Producto.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p = new Producto();
    $p->id_producto = $_POST['id_producto'];
    $p->nombre = $_POST['nombre'];
    $p->descripcion = $_POST['descripcion'];
    $p->precio = $_POST['precio'];
    $p->stock = $_POST['stock'];
    $p->id_categoria = $_POST['id_categoria'];
    $p->imagen_url = $_POST['imagen_url'];

    if ($p->actualizar()) {
        header('Location: consulta.php?m=1');
        exit;
    } else {
        header('Location: consulta.php?m=0');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar producto</title>
    <?php include('cabecera.php'); ?>
</head>
<body>
<?php include('menu.php'); ?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            Editar producto
        </div>
        <div class="card-body">
            <form action="editar.php" method="POST">
                <input type="hidden" name="id_producto" value="<?php echo $_GET['id'] ?? ''; ?>">

                <div class="mb-3">
                    <label>Nombre:</label>
                    <input type="text" name="nombre" class="form-control" 
                           value="<?php echo htmlspecialchars($_GET['nombre'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label>Descripción:</label>
                    <textarea name="descripcion" class="form-control"><?php echo htmlspecialchars($_GET['descripcion'] ?? ''); ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Precio:</label>
                    <input type="number" step="0.01" name="precio" class="form-control" 
                           value="<?php echo $_GET['precio'] ?? ''; ?>">
                </div>

                <div class="mb-3">
                    <label>Stock:</label>
                    <input type="number" name="stock" class="form-control" 
                           value="<?php echo $_GET['stock'] ?? ''; ?>">
                </div>

                <div class="mb-3">
                    <label>Categoría:</label>
                    <select name="id_categoria" class="form-control">
                        <option value="1">Piñata tradicional</option>
                        <option value="2">Piñatas 2D</option>
                        <option value="3">Piñatas 3D</option>
                        <option value="4">Otras</option>
                        <option value="5">Accesorios</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>URL de imagen:</label>
                    <input type="text" name="imagen_url" class="form-control" 
                           value="<?php echo htmlspecialchars($_GET['imagen_url'] ?? ''); ?>">
                </div>

                <button type="submit" class="btn btn-success">Guardar cambios</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>

