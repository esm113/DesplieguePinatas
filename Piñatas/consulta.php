<?php
session_start();
require_once('auth.php');
requerirAdmin();
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme='dark'>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de productos</title>
    <?php include("cabecera.php"); ?>

    <script>
        function confirmar(id_producto) {
            if (confirm("¿Estás seguro de que deseas eliminar este producto?")) {
                let formulario = document.createElement('form');
                formulario.action = 'eliminar.php';
                formulario.method = 'post';

                let id = document.createElement('input');
                id.type = 'hidden';
                id.name = 'id_producto';
                id.value = id_producto;

                formulario.appendChild(id);
                document.body.appendChild(formulario);
                formulario.submit();
            }
        }
    </script>
</head>
<body>
    <?php include("menu.php"); ?>

    <div class="card m-4">
        <div class="card-body">

            <form action="consulta.php" method="get" class="row">
                <div class="col-8 mt-2 mb-2">
                    <input type="text" name="nom" class="form-control" placeholder="Escribe el nombre para filtrar">
                </div>
                <div class="col-4 mt-2 mb-2">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                </div>
            </form>
        </div>

        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Categoría</th>
                    <th>Imagen</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                require("Producto.php");
                $p = new Producto();

                // Si se usa el filtro por nombre
                if (isset($_GET['nom']) && !empty($_GET['nom'])) {
                    $productos = $p->consultar('nombre LIKE "%' . $_GET['nom'] . '%"');
                } else {
                    $productos = $p->consultar();
                }

                foreach ($productos as $pro) {
                ?>
                    <tr>
                        <td><?php echo $pro->id_producto; ?></td>
                        <td><?php echo htmlspecialchars($pro->nombre); ?></td>
                        <td><?php echo htmlspecialchars($pro->descripcion); ?></td>
                        <td><?php echo number_format($pro->precio, 2); ?></td>
                        <td><?php echo $pro->stock; ?></td>
                        <td><?php echo htmlspecialchars($pro->id_categoria); ?></td>
                        <td>
                            <?php if (!empty($pro->imagen_url)) { ?>
                                <img src="<?php echo $pro->imagen_url; ?>" alt="imagen" width="60">
                            <?php } else { ?>
                                <span class="text-muted">Sin imagen</span>
                            <?php } ?>
                        </td>
                        <td>
                            <a href="editar.php?
                                id=<?php echo $pro->id_producto; ?>
                                &nombre=<?php echo urlencode($pro->nombre); ?>
                                &descripcion=<?php echo urlencode($pro->descripcion); ?>
                                &precio=<?php echo $pro->precio; ?>
                                &stock=<?php echo $pro->stock; ?>
                                &id_categoria=<?php echo $pro->id_categoria; ?>
                                &imagen_url=<?php echo urlencode($pro->imagen_url); ?>"
                                class="btn btn-warning btn-sm">
                                <span class="fa fa-edit"></span>
                            </a>

                            <button class="btn btn-danger btn-sm" onclick="confirmar('<?php echo $pro->id_producto; ?>')">
                                <span class="fa fa-trash"></span>
                            </button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <?php
        if (isset($_GET['m'])) {
            switch ($_GET['m']) {
                case 0:
                    echo '<div class="alert alert-danger">❌ No ha sido posible actualizar el registro.</div>';
                    break;
                case 1:
                    echo '<div class="alert alert-success">✅ Actualización satisfactoria del producto.</div>';
                    break;
                case 2:
                    echo '<div class="alert alert-success">🗑️ Eliminación satisfactoria del producto.</div>';
                    break;
                case 3:
                    echo '<div class="alert alert-danger">⚠️ La eliminación no pudo realizarse.</div>';
                    break;
            }
        }
        ?>
    </div>
</body>
</html>
