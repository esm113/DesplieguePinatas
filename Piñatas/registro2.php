<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de producto</title>
    <?php include('cabecera.php');?>
</head>
<body>
    <?php include('menu.php'); ?>

    <div class="offset-3 col-6 mt-3">
        <div class="card">
            <div class="card-body">

            <form action="registro.php" method="post">
                <div class="mt-3">
                    <label for="id">ID Producto: </label>
                    <input type="text" name="idProducto" id="id" class="form-control">
                </div>
                <div class="mt-3">
                    <label for="nombre">Nombre: </label>
                    <input type="text" name="nombre" id="nombre" class="form-control">
                </div>
                <div class="mt-3">
                    <label for="cantidad">Descripción: </label>
                    <textarea name="descripcion" id="descripcion" rows="3" class="form-control"></textarea>
                </div>
                <div class="mt-3">
                    <label for="precio">Precio: </label>
                    <input type="text" name="precio" id="precio" class="form-control">
                </div>
                <div class="mt-3">
                    <label for="cantidad">Stock: </label>
                    <input type="text" name="cantidad" id="cantidad" class="form-control">
                </div>                
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>

            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idProducto'], $_POST['nombre'], $_POST['cantidad'], $_POST['precio'])) {
                require_once('Producto.php');

                $p = new Producto();
                $p->idProducto = $_POST['idProducto'];
                $p->nombre = $_POST['nombre'];
                $p->cantidad = $_POST['cantidad'];
                $p->precio = $_POST['precio'];

                $res = $p->insertar();

                if ($res) {
                    echo '<div class="alert alert-success">El producto se ha guardado satisfactoriamente.</div>';
                } else {
                    echo '<div class="alert alert-danger">El producto no se ha podido guardar.</div>';
                }
            }
            ?>
        </form>
        </div>
        </div>
    </div>
</body>
</html>