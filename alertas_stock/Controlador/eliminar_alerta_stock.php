<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Eliminar Alerta de Stock</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Eliminar Alerta de Stock</h1>
    <p>¿Estás seguro de que deseas eliminar la alerta de stock <strong><?php echo $alertaStock['mensaje']; ?></strong> (ID: <?php echo $alertaStock['id_alerta']; ?>)?</p>

    <form action="controlador.php?action=eliminar" method="POST">
        <input type="hidden" name="id_alerta" value="<?php echo $alertaStock['id_alerta']; ?>">
        <input type="submit" value="Sí, eliminar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
