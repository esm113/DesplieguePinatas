<?php

session_start();
require_once('auth.php');
requerirAdmin();

require_once('Producto.php');
require_once('conexion.php');

// Si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p = new Producto();
    $p->nombre = $_POST['nombre'];
    $p->descripcion = $_POST['descripcion'];
    $p->precio = $_POST['precio'];
    $p->stock = $_POST['stock'];
    $p->id_categoria = $_POST['id_categoria'];
    $p->imagen_url = $_POST['imagen_url'];

    if ($p->insertar()) {
        header('Location: consulta.php?m=1');
        exit;
    } else {
        header('Location: consulta.php?m=0');
        exit;
    }
}

// Conexión para mostrar categorías en el select
$conexion = new Conexion();
$conexion->conectar();
$categorias = $conexion->enlace->query("SELECT id_categoria, nombre_categoria FROM categorias");
?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar producto</title>
    <?php include("cabecera.php"); ?>
</head>
<body>
    <?php include("menu.php"); ?>

    <div class="container mt-4 mb-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0 text-center">Registro de Producto</h4>
            </div>
            <div class="card-body">
                <form action="registro.php" method="POST">
                    <!-- Nombre -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre del producto</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" required>
                    </div>

                    <!-- Descripción -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea name="descripcion" id="descripcion" class="form-control" rows="3"></textarea>
                    </div>

                    <!-- Precio -->
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio</label>
                        <input type="number" step="0.01" name="precio" id="precio" class="form-control" required>
                    </div>

                    <!-- Stock -->
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock</label>
                        <input type="number" name="stock" id="stock" class="form-control" value="0" min="0" required>
                    </div>

                    <!-- Categoría -->
                    <div class="mb-3">
                        <label for="id_categoria" class="form-label">Categoría</label>
                        <select name="id_categoria" id="id_categoria" class="form-select" required>
                            <option value="">Seleccione una categoría</option>
                            <?php while ($cat = $categorias->fetch_assoc()) { ?>
                                <option value="<?php echo $cat['id_categoria']; ?>">
                                    <?php echo htmlspecialchars($cat['nombre_categoria']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <!-- Imagen -->
                    <div class="mb-3">
                        <label for="imagen_url" class="form-label">URL de imagen</label>
                        <input type="text" name="imagen_url" id="imagen_url" class="form-control" 
                               placeholder="Ejemplo: img/piñata1.jpg">
                    </div>

                    <!-- Botón -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fa fa-save"></i> Guardar producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

