<?php
session_start();

// Verificar si ya está logueado
if (isset($_SESSION['usuario'])) {
    header('Location: Inicio.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Incluir archivos necesarios
    require_once('conexion.php');
    
    // Verificar si el archivo Usuario.php existe
    if (!file_exists('Usuario.php')) {
        $_SESSION['error'] = "Error del sistema. Contacte al administrador.";
        header('Location: login.php');
        exit;
    }
    
    require_once('Usuario.php');
    
    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña'];
    
    try {
        $usuario = new Usuario();
        $usuario_logueado = $usuario->login($correo, $contraseña);
        
        if ($usuario_logueado) {
            $_SESSION['usuario'] = [
                'id' => $usuario_logueado['id_usuario'],
                'nombre' => $usuario_logueado['nombre'],
                'correo' => $usuario_logueado['correo'],
                'rol' => $usuario_logueado['rol']
            ];
            
            header('Location: Inicio.php');
            exit;
        } else {
            $_SESSION['error'] = "Correo o contraseña incorrectos";
        }
    } catch (Exception $e) {
        $_SESSION['error'] = "Error del sistema: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <?php include("cabecera.php"); ?>
    <style>
        .login-container {
            max-width: 400px;
            margin: 100px auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">Iniciar Sesión</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form action="login.php" method="POST">
                        <div class="mb-3">
                            <label for="correo" class="form-label">Correo electrónico</label>
                            <input type="email" name="correo" id="correo" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="contraseña" class="form-label">Contraseña</label>
                            <input type="password" name="contraseña" id="contraseña" class="form-control" required>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>