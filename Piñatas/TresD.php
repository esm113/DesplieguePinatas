<?php
session_start();
require_once('Producto.php');
$p = new Producto();

// Obtener término de búsqueda si existe
$termino_busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';

// Consultar productos con filtro de búsqueda
if (!empty($termino_busqueda)) {
    // Buscar en la categoría 3D con el término de búsqueda
    $productos = $p->buscar("c.nombre_categoria = 'Piñatas 3D'", $termino_busqueda);
} else {
    // Mostrar todos los productos de la categoría 3D
    $productos = $p->consultar("c.nombre_categoria = 'Piñatas 3D'");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Piñatas 3D</title>
    <?php include('cabecera.php');?>
</head>
<body>
    <?php include('menu.php'); ?>
    
        
    <!-- Mostrar mensajes -->
    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Mostrar resultados de búsqueda -->
    <?php if (!empty($termino_busqueda)): ?>
        <div class="container mt-3">
            <div class="alert alert-info">
                <h6>Resultados de búsqueda para: "<?php echo htmlspecialchars($termino_busqueda); ?>"</h6>
                <p class="mb-0">Se encontraron <?php echo count($productos); ?> productos</p>
            </div>
        </div>
    <?php endif; ?>

    <!-- Tarjetas -->
    <div class="container my-5">
        <div class="row g-4 justify-content-center">
            <?php if (!empty($productos)): ?>
                <?php foreach ($productos as $pro): ?>
                    <div class="col-md-3">
                        <div class="card h-100 shadow-sm">
                            <img src="<?php echo htmlspecialchars($pro->imagen_url ?: 'img/sin_imagen.png'); ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($pro->nombre); ?>"
                                 style="height: 200px; object-fit: contain;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">$<?php echo number_format($pro->precio, 2); ?></h5>
                                <p class="card-text flex-grow-1"><?php echo htmlspecialchars($pro->nombre); ?></p>
                                <form action="agregar_carrito.php" method="POST" class="mt-auto">
                                    <input type="hidden" name="id_producto" value="<?php echo $pro->id_producto; ?>">
                                    <input type="hidden" name="nombre" value="<?php echo htmlspecialchars($pro->nombre); ?>">
                                    <input type="hidden" name="precio" value="<?php echo $pro->precio; ?>">
                                    <button type="submit" class="btn btn-primary w-100">
                                        Seleccionar <i class="fa-solid fa-cart-shopping"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-warning">
                        <?php if (!empty($termino_busqueda)): ?>
                            <h4>No se encontraron productos</h4>
                            <p>No hay resultados para "<?php echo htmlspecialchars($termino_busqueda); ?>"</p>
                            <a href="TresD.php" class="btn btn-primary">Ver todos los productos</a>
                        <?php else: ?>
                            <h4>No hay piñatas 3D registradas aún.</h4>
                            <a href="registro.php" class="btn btn-primary mt-3">
                                <i class="fas fa-plus"></i> Agregar Productos
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>