<?php
// NO incluir session_start() aquí
?>
<nav class="text-center" style="background-color: #510163ff;">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
      <img src="img/titulo.png" class="img-fluid" alt="...">
    </a>
  </div>
</nav>
<nav class="navbar " style="background-color: rgba(61, 3, 61, 1);" >
  <div class="container-fluid">
    <a class="navbar-brand"></a>
    <form class="d-flex" role="search" method="GET" action="">
      <input class="form-control me-2" 
             type="search" 
             name="busqueda" 
             placeholder="Buscar productos..." 
             aria-label="Search"
             value="<?php echo isset($_GET['busqueda']) ? htmlspecialchars($_GET['busqueda']) : ''; ?>"/>
      <button class="btn btn-outline-success" type="submit">Buscar</button>
    </form>
  </div>
</nav>
<ul class="nav nav-pills">
  <li class="nav-item">
    <a class="nav-link active" aria-current="page" href="Inicio.php">Inicio</a>
  </li>
  <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">Temáticas</a>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="Tradicionales.php">Piñata Tradicional</a></li>
      <li><a class="dropdown-item" href="TresD.php">Piñatas 3D</a></li>
      <li><a class="dropdown-item" href="DosD.php">Piñatas 2D</a></li>
      <li><a class="dropdown-item" href="Otras.php">Otras</a></li>
      <li><a class="dropdown-item" href="Accesorios.php">Accesorios</a></li>
      <li><a class="dropdown-item" href="Promociones.php">Promociones</a></li>
    </ul>
  </li>
  <li class="nav-item">
    <a href="carrito.php" class="nav-link">
        <i class="fa-solid fa-cart-shopping"></i> Carrito
        <?php if (isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0): ?>
            <span class="badge bg-danger">
                <?php 
                $totalItems = 0;
                foreach ($_SESSION['carrito'] as $item) {
                    $totalItems += $item['cantidad'];
                }
                echo $totalItems;
                ?>
            </span>
        <?php endif; ?>
    </a>
  </li>
  
  <?php if (isset($_SESSION['usuario']) && $_SESSION['usuario']['rol'] === 'admin'): ?>
  <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">Administración</a>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="registro.php">Agregar Producto</a></li>
      <li><a class="dropdown-item" href="consulta.php">Consultar Productos</a></li>
      <li><hr class="dropdown-divider"></li>
      <li><a class="dropdown-item" href="registro_usuario.php">Registrar Usuario</a></li>
      <li><a class="dropdown-item" href="gestion_usuarios.php">Gestionar Usuarios</a></li>
    </ul>
  </li>
  <?php endif; ?>
  
  <li class="nav-item ms-auto">
    <?php if (isset($_SESSION['usuario'])): ?>
        <div class="nav-link">
            <i class="fa fa-user"></i> <?php echo $_SESSION['usuario']['nombre']; ?>
            (<?php echo $_SESSION['usuario']['rol']; ?>)
            <a href="logout.php" class="btn btn-sm btn-outline-danger ms-2">Cerrar Sesión</a>
        </div>
    <?php else: ?>
        <a href="login.php" class="nav-link">
            <i class="fa fa-sign-in"></i> Iniciar Sesión
        </a>
    <?php endif; ?>
  </li>
</ul>