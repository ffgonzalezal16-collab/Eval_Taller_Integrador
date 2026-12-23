<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Eliminar Movimiento de Inventario</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Eliminar Movimiento de Inventario</h1>
    <p>¿Estás seguro de que deseas eliminar el movimiento de inventario (ID: <?php echo $movimientoInventario['id_movimiento']; ?>)?</p>

    <form action="controlador.php?action=eliminar" method="POST">
        <input type="hidden" name="id_movimiento" value="<?php echo $movimientoInventario['id_movimiento']; ?>">
        <input type="submit" value="Sí, eliminar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
