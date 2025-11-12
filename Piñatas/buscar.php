<?php
session_start();
require_once('Producto.php');
$p = new Producto();

$termino_busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';

if (!empty($termino_busqueda)) {
    // Buscar en todas las categorías
    $productos = $p->buscar("", $termino_busqueda);
} else {
    $productos = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar Productos</title>
    <?php include('cabecera.php');?>
</head>
<body>
    <?php include('menu.php'); ?>
    
    <!-- Barra de búsqueda -->
    <nav class="navbar bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand">Búsqueda Global</a>
            <form class="d-flex" role="search" method="GET" action="buscar.php">
                <input class="form-control me-2" 
                       type="search" 
                       name="busqueda" 
                       placeholder="Buscar en todos los productos..." 
                       aria-label="Search"
                       value="<?php echo htmlspecialchars($termino_busqueda); ?>"/>
                <button class="btn btn-outline-success" type="submit">Buscar</button>
            </form>
        </div>
    </nav>

    <!-- Resultados -->
    <div class="container my-5">
        <?php if (!empty($termino_busqueda)): ?>
            <div class="alert alert-info mb-4">
                <h6>Resultados de búsqueda para: "<?php echo htmlspecialchars($termino_busqueda); ?>"</h6>
                <p class="mb-0">Se encontraron <?php echo count($productos); ?> productos en todas las categorías</p>
            </div>
        <?php endif; ?>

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
                                <p class="card-text flex-grow-1">
                                    <strong><?php echo htmlspecialchars($pro->nombre); ?></strong><br>
                                    <small class="text-muted">Categoría: <?php echo htmlspecialchars($pro->nombre_categoria); ?></small>
                                </p>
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
            <?php elseif (!empty($termino_busqueda)): ?>
                <div class="col-12 text-center">
                    <div class="alert alert-warning">
                        <h4>No se encontraron productos</h4>
                        <p>No hay resultados para "<?php echo htmlspecialchars($termino_busqueda); ?>"</p>
                        <a href="TresD.php" class="btn btn-primary">Ver productos 3D</a>
                        <a href="Tradicionales.php" class="btn btn-secondary">Ver productos tradicionales</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>