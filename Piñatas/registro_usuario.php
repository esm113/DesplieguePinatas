<?php
session_start();
require_once('auth.php');

// Verificar si es administrador
if (!esAdmin()) {
    header('Location: Inicio.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once('Usuario.php');
    
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña'];
    $rol = $_POST['rol'];
    
    $usuario = new Usuario();
    if ($usuario->registrar($nombre, $correo, $contraseña, $rol)) {
        $_SESSION['mensaje'] = "Usuario registrado exitosamente";
        header('Location: gestion_usuarios.php');
        exit;
    } else {
        $_SESSION['error'] = "Error al registrar usuario. El correo ya existe.";
    }
}
?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Usuario</title>
    <?php include("cabecera.php"); ?>
</head>
<body>
    <?php include("menu.php"); ?>
    
    <div class="container mt-4 mb-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0 text-center">Registro de Usuario</h4>
            </div>
            <div class="card-body">
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form action="registro_usuario.php" method="POST">
                    <!-- Nombre -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre completo</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" required>
                    </div>

                    <!-- Correo -->
                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo electrónico</label>
                        <input type="email" name="correo" id="correo" class="form-control" required>
                    </div>

                    <!-- Contraseña -->
                    <div class="mb-3">
                        <label for="contraseña" class="form-label">Contraseña</label>
                        <input type="password" name="contraseña" id="contraseña" class="form-control" required minlength="6">
                    </div>

                    <!-- Rol -->
                    <div class="mb-3">
                        <label for="rol" class="form-label">Rol</label>
                        <select name="rol" id="rol" class="form-select" required>
                            <option value="empleado">Empleado</option>
                            <option value="admin">Administrador</option>
                        </select>
                    </div>

                    <!-- Botones -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fa fa-user-plus"></i> Registrar Usuario
                        </button>
                        <a href="gestion_usuarios.php" class="btn btn-secondary px-4">
                            <i class="fa fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>