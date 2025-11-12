<?php
require_once('conexion.php');

class Usuario {
    private $conexion;
    
    public function __construct() {
        $this->conexion = new Conexion();
        $this->conexion->conectar();
    }
    
    public function login($correo, $contraseña) {
        $sql = "SELECT * FROM usuarios WHERE correo = ?";
        $stmt = $this->conexion->enlace->prepare($sql);
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $usuario = $result->fetch_assoc();
            // Verificar la contraseña (asumiendo que está hasheada)
            if (password_verify($contraseña, $usuario['contraseña'])) {
                return $usuario;
            }
        }
        return false;
    }
    
    public function registrar($nombre, $correo, $contraseña, $rol = 'empleado') {
        // Verificar si el correo ya existe
        $sql_check = "SELECT id_usuario FROM usuarios WHERE correo = ?";
        $stmt_check = $this->conexion->enlace->prepare($sql_check);
        $stmt_check->bind_param("s", $correo);
        $stmt_check->execute();
        
        if ($stmt_check->get_result()->num_rows > 0) {
            return false; // Correo ya existe
        }
        
        // Hash de la contraseña
        $contraseña_hash = password_hash($contraseña, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO usuarios (nombre, correo, contraseña, rol) VALUES (?, ?, ?, ?)";
        $stmt = $this->conexion->enlace->prepare($sql);
        $stmt->bind_param("ssss", $nombre, $correo, $contraseña_hash, $rol);
        
        return $stmt->execute();
    }
    
    public function listarUsuarios() {
        $sql = "SELECT id_usuario, nombre, correo, rol, fecha_registro FROM usuarios ORDER BY fecha_registro DESC";
        $result = $this->conexion->enlace->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>