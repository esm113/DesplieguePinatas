<?php
require_once('conexion.php');

class Producto {
    public $id_producto;
    public $nombre;
    public $descripcion;
    public $precio;
    public $stock;
    public $id_categoria;
    public $imagen_url;

    private $conexion;

    public function __construct() {
        $this->conexion = new Conexion();
        $this->conexion->conectar();
    }

    // INSERTAR
    public function insertar() {
        $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, id_categoria, imagen_url)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conexion->enlace->prepare($sql);

        if (!$stmt) {
            die("Error al preparar la consulta: " . $this->conexion->enlace->error);
        }

        $stmt->bind_param(
            'ssdiss',
            $this->nombre,
            $this->descripcion,
            $this->precio,
            $this->stock,
            $this->id_categoria,
            $this->imagen_url
        );

        $res = $stmt->execute();
        return $res && $stmt->affected_rows > 0;
    }

    // ACTUALIZAR
    public function actualizar() {
        $sql = "UPDATE productos 
                SET nombre = ?, descripcion = ?, precio = ?, stock = ?, id_categoria = ?, imagen_url = ?
                WHERE id_producto = ?";
        $stmt = $this->conexion->enlace->prepare($sql);

        if (!$stmt) {
            die("Error al preparar la consulta: " . $this->conexion->enlace->error);
        }

        $stmt->bind_param(
            'ssdissi',
            $this->nombre,
            $this->descripcion,
            $this->precio,
            $this->stock,
            $this->id_categoria,
            $this->imagen_url,
            $this->id_producto
        );

        $res = $stmt->execute();
        return $res && $stmt->affected_rows >= 0;
    }

    // ELIMINAR
    public function eliminar() {
        $sql = "DELETE FROM productos WHERE id_producto = ?";
        $stmt = $this->conexion->enlace->prepare($sql);

        if (!$stmt) {
            die("Error al preparar la consulta: " . $this->conexion->enlace->error);
        }

        $stmt->bind_param('i', $this->id_producto);
        $res = $stmt->execute();

        return $res && $stmt->affected_rows > 0;
    }

    // CONSULTAR
    public function consultar($condicion = null) {
        $condicion = $condicion ? ' WHERE ' . $condicion : '';
        $sql = "SELECT p.*, c.nombre_categoria 
                FROM productos p
                LEFT JOIN categorias c ON p.id_categoria = c.id_categoria" . $condicion;

        $res = mysqli_query($this->conexion->enlace, $sql);
        $productos = [];

        while ($fila = $res->fetch_assoc()) {
            $p = new Producto();
            $p->id_producto = $fila['id_producto'];
            $p->nombre = $fila['nombre'];
            $p->descripcion = $fila['descripcion'];
            $p->precio = $fila['precio'];
            $p->stock = $fila['stock'];
            $p->id_categoria = $fila['nombre_categoria'] ?? 'Sin categoría';
            $p->imagen_url = $fila['imagen_url'];
            $productos[] = $p;
        }

        return $productos;
    }
    //Metodo para buscar
    public function buscar($filtro_categoria = "", $termino) {
    $sql = "SELECT p.*, c.nombre_categoria 
            FROM productos p 
            INNER JOIN categorias c ON p.id_categoria = c.id_categoria";
    
    $condiciones = [];
    $params = [];
    $tipos = "";
    
    // Filtro de categoría si se especifica
    if (!empty($filtro_categoria)) {
        $condiciones[] = $filtro_categoria;
    }
    
    // Filtro de búsqueda
    if (!empty($termino)) {
        $condiciones[] = "(p.nombre LIKE ? OR p.descripcion LIKE ?)";
        $termino_like = "%" . $termino . "%";
        $params[] = $termino_like;
        $params[] = $termino_like;
        $tipos .= "ss";
    }
    
    // Construir WHERE
    if (!empty($condiciones)) {
        $sql .= " WHERE " . implode(" AND ", $condiciones);
    }
    
    $sql .= " ORDER BY p.nombre";
    
    if ($stmt = $this->conexion->enlace->prepare($sql)) {
        if (!empty($params)) {
            $stmt->bind_param($tipos, ...$params);
        }
        $stmt->execute();
        $resultado = $stmt->get_result();
        $productos = [];
        
        while ($fila = $resultado->fetch_assoc()) {
            $producto = new Producto();
            $producto->id_producto = $fila['id_producto'];
            $producto->nombre = $fila['nombre'];
            $producto->descripcion = $fila['descripcion'];
            $producto->precio = $fila['precio'];
            $producto->stock = $fila['stock'];
            $producto->id_categoria = $fila['id_categoria'];
            $producto->imagen_url = $fila['imagen_url'];
            $producto->fecha_creacion = $fila['fecha_creacion'];
            $producto->nombre_categoria = $fila['nombre_categoria'];
            $productos[] = $producto;
        }
        return $productos;
    }
    return [];
}
}
?>

