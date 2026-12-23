<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Eliminar Venta</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Eliminar Venta</h1>
    <p>¿Estás seguro de que deseas eliminar la venta (ID: <?php echo $venta['id_venta']; ?>)?</p>

    <form action="controlador.php?action=eliminar" method="POST">
        <input type="hidden" name="id_venta" value="<?php echo $venta['id_venta']; ?>">
        <input type="submit" value="Sí, eliminar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
