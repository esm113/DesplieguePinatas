<?php
session_start();
require_once('Producto.php');
$p = new Producto();

// Obtener productos de la categoría "Promociones"
$productos = $p->consultar("c.nombre_categoria = 'Promociones'");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promociones - Piñatas</title>
    <?php include('cabecera.php');?>
    <style>
        .promo-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1;
        }
        .card:hover {
            transform: translateY(-5px);
            transition: transform 0.3s;
        }
    </style>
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

    <!-- Banner de Promociones -->
    <div class="bg-warning text-dark py-5 mb-5">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">🎊 Promociones Especiales</h1>
            <p class="lead">Paquetes completos para hacer tu fiesta inolvidable</p>
            <div class="row mt-4 justify-content-center">
                <div class="col-md-8">
                    <div class="alert alert-success">
                        <h5 class="mb-0">💥 ¡Ofertas por tiempo limitado! 💥</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjetas de Promociones -->
    <div class="container my-5">
        <div class="row g-4 justify-content-center">
            <?php if (!empty($productos)): ?>
                <?php foreach ($productos as $pro): ?>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-lg border-0 position-relative">
                            <span class="badge bg-danger promo-badge fs-6">OFERTA</span>
                            <img src="<?php echo htmlspecialchars($pro->imagen_url ?: 'img/sin_imagen.png'); ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($pro->nombre); ?>"
                                 style="height: 250px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h4 class="card-title text-primary"><?php echo htmlspecialchars($pro->nombre); ?></h4>
                                <p class="card-text flex-grow-1"><?php echo htmlspecialchars($pro->descripcion); ?></p>
                                <div class="mt-auto">
                                    <h3 class="text-success mb-3">$<?php echo number_format($pro->precio, 2); ?></h3>
                                    <form action="agregar_carrito.php" method="POST" class="mt-auto">
                                        <input type="hidden" name="id_producto" value="<?php echo $pro->id_producto; ?>">
                                        <input type="hidden" name="nombre" value="<?php echo htmlspecialchars($pro->nombre); ?>">
                                        <input type="hidden" name="precio" value="<?php echo $pro->precio; ?>">
                                        <button type="submit" class="btn btn-warning w-100 btn-lg fw-bold">
                                            <i class="fa-solid fa-cart-plus"></i> Agregar al Carrito
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info py-5">
                        <i class="fas fa-gift fa-4x text-muted mb-4"></i>
                        <h3>¡Promociones en Camino!</h3>
                        <p class="lead">Estamos preparando ofertas especiales para ti.</p>
                        <p class="text-muted">Vuelve pronto para descubrir nuestras promociones.</p>
                        <a href="Inicio.php" class="btn btn-primary mt-3">Volver al Inicio</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>