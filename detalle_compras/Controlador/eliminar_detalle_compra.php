<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Eliminar Detalle de Compra</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Eliminar Detalle de Compra</h1>
    <p>¿Estás seguro de que deseas eliminar el detalle de compra (ID: <?php echo $detalleCompra['id_detalle_compra']; ?>)?</p>

    <form action="controlador.php?action=eliminar" method="POST">
        <input type="hidden" name="id_detalle_compra" value="<?php echo $detalleCompra['id_detalle_compra']; ?>">
        <input type="submit" value="Sí, eliminar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
