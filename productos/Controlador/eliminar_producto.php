<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../config/archivos.php';
require_rol([1, 2, 4]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Eliminar Producto</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Eliminar Producto</h1>
    <p>¿Estás seguro de que deseas eliminar el producto <strong><?php echo $producto['nombre']; ?></strong> (ID: <?php echo $producto['id_producto']; ?>)?</p>

    <form action="controlador.php?action=eliminar" method="POST">
        <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">
        <input type="submit" value="Sí, eliminar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
