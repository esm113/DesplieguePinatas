<?php
session_start();
require_once('Producto.php');
$p = new Producto();

// Obtener productos de la categoría "Promociones"
$promociones = $p->consultar("c.nombre_categoria = 'Promociones'");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - Piñatas</title>
    <?php include('cabecera.php');?>
    <style>
        .carousel-image {
            height: 500px;
            object-fit: cover;
        }
        .promocion-card {
            transition: transform 0.3s;
        }
        .promocion-card:hover {
            transform: translateY(-5px);
        }
        .badge-promocion {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1;
        }
    </style>
</head>
<body>
    <?php include('menu.php'); ?>

    <!-- Carrusel de imágenes -->
    <div id="carouselExample" class="carousel slide mb-5">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="img/paq/paq2.jpeg" class="d-block w-100 carousel-image" alt="Promoción 1">
            </div>
            <div class="carousel-item">
                <img src="img/paq/paq1.jpeg" class="d-block w-100 carousel-image" alt="Promoción 2">
            </div>
            <div class="carousel-item">
                <img src="img/paq/paq3.jpeg" class="d-block w-100 carousel-image" alt="Promoción 3">
            </div>
            <div class="carousel-item">
                <img src="img/paq/paq4.jpeg" class="d-block w-100 carousel-image" alt="Promoción 4">
            </div>
            <div class="carousel-item">
                <img src="img/paq/paq5.jpeg" class="d-block w-100 carousel-image" alt="Promoción 5">
            </div>
            <div class="carousel-item">
                <img src="img/paq/paq6.jpeg" class="d-block w-100 carousel-image" alt="Promoción 6">
            </div>
            <div class="carousel-item">
                <img src="img/paq/paq7.jpeg" class="d-block w-100 carousel-image" alt="Promoción 7">
            </div>
            <div class="carousel-item">
                <img src="img/paq/paq8.jpeg" class="d-block w-100 carousel-image" alt="Promoción 8">
            </div>
        </div>
        
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Sección de Promociones -->
    <div class="container my-5">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="display-4 text-primary">🎉 Promociones Especiales</h2>
                <p class="lead">Paquetes exclusivos para tus fiestas</p>
            </div>
        </div>

        <!-- Mostrar mensajes -->
        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Tarjetas de Promociones -->
        <div class="row g-4 justify-content-center">
            <?php if (!empty($promociones)): ?>
                <?php foreach ($promociones as $promo): ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="card h-100 shadow-sm promocion-card position-relative">
                            <span class="badge bg-danger badge-promocion">🔥 Oferta</span>
                            <img src="<?php echo htmlspecialchars($promo->imagen_url ?: 'img/sin_imagen.png'); ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($promo->nombre); ?>"
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-primary"><?php echo htmlspecialchars($promo->nombre); ?></h5>
                                <p class="card-text flex-grow-1 small"><?php echo htmlspecialchars($promo->descripcion); ?></p>
                                <div class="mt-auto">
                                    <h4 class="text-success mb-3">$<?php echo number_format($promo->precio, 2); ?></h4>
                                    <form action="agregar_carrito.php" method="POST" class="mt-auto">
                                        <input type="hidden" name="id_producto" value="<?php echo $promo->id_producto; ?>">
                                        <input type="hidden" name="nombre" value="<?php echo htmlspecialchars($promo->nombre); ?>">
                                        <input type="hidden" name="precio" value="<?php echo $promo->precio; ?>">
                                        <button type="submit" class="btn btn-warning w-100 fw-bold">
                                            <i class="fa-solid fa-bolt"></i> Comprar Promoción
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        <h4>¡Próximamente!</h4>
                        <p>Estamos preparando promociones especiales para ti.</p>
                        <p class="small text-muted">Mientras tanto, explora nuestras categorías de piñatas.</p>
                        <div class="mt-3">
                            <a href="TresD.php" class="btn btn-outline-primary me-2">Piñatas 3D</a>
                            <a href="Tradicionales.php" class="btn btn-outline-success me-2">Tradicionales</a>
                            <a href="Accesorios.php" class="btn btn-outline-info">Accesorios</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Sección de Categorías -->
    <div class="container my-5">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h3 class="text-secondary">Explora Nuestras Categorías</h3>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card text-center border-0">
                    <div class="card-body">
                        <i class="fas fa-star fa-3x text-warning mb-3"></i>
                        <h5 class="card-title">Piñatas 3D</h5>
                        <p class="card-text">Figuras tridimensionales únicas</p>
                        <a href="TresD.php" class="btn btn-outline-primary">Ver Productos</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center border-0">
                    <div class="card-body">
                        <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Tradicionales</h5>
                        <p class="card-text">Diseños clásicos y coloridos</p>
                        <a href="Tradicionales.php" class="btn btn-outline-success">Ver Productos</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center border-0">
                    <div class="card-body">
                        <i class="fas fa-gift fa-3x text-info mb-3"></i>
                        <h5 class="card-title">Accesorios</h5>
                        <p class="card-text">Complementos para tu fiesta</p>
                        <a href="Accesorios.php" class="btn btn-outline-info">Ver Productos</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center border-0">
                    <div class="card-body">
                        <i class="fas fa-fire fa-3x text-warning mb-3"></i>
                        <h5 class="card-title">Promociones</h5>
                        <p class="card-text">Ofertas especiales</p>
                        <a href="Promociones.php" class="btn btn-outline-warning">Ver Ofertas</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Inicializar carrusel
        var myCarousel = new bootstrap.Carousel(document.getElementById('carouselExample'), {
            interval: 3000,
            wrap: true
        });
    </script>
</body>
</html>