<?php
// Se declara una clase llamada Conexion
class Conexion {

    // Propiedades privadas: solo accesibles dentro de la clase
    private $servidor = '127.0.0.1'; // Dirección del servidor de base de datos (localhost)
    private $usuario = 'root';       // Usuario de la base de datos (recomendado usar otro en producción)
    private $pass = 'root';          // Contraseña del usuario
    private $db = 'pinata';       // Nombre de la base de datos a la que se quiere conectar

    // Propiedad pública: se puede acceder desde fuera de la clase
    public $enlace;

    // Método público que se encargará de realizar la conexión a la base de datos
    public function conectar() {

        // Se establece la conexión usando mysqli_connect() y se guarda en $enlace
        $this->enlace = mysqli_connect(
            $this->servidor,
            $this->usuario,
            $this->pass,
            $this->db
        );

        // Si ocurre un error en la conexión, se detiene el script y se muestra un mensaje de error
        if (mysqli_connect_errno()) {
            // ⚠️ Aquí había un error tipográfico: se corregirá en esta versión
            die('Ocurrió un error en la conexión: ' . mysqli_connect_error());
        }

        // Si no hubo errores, se retorna el enlace de conexión para usarlo en otras partes del código
        return $this->enlace;
    } 
}
?>