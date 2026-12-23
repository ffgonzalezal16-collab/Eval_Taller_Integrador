<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Envío</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Agregar Envío</h1>
    <form action="controlador.php?action=insertar" method="POST">

        <p>
            <label for="id_venta">ID Venta:</label><br/>
            <input type="number" id="id_venta" name="id_venta" required>
        </p>

        <p>
            <label for="id_viaje">ID Viaje (opcional):</label><br/>
            <input type="number" id="id_viaje" name="id_viaje">
        </p>

        <input type="submit" value="Guardar">
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
