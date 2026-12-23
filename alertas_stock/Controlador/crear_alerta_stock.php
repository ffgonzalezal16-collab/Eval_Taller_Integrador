<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Alerta de Stock</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Agregar Alerta de Stock</h1>
    <form action="controlador.php?action=insertar" method="POST">

        <p>
            <label for="id_producto">ID Producto:</label><br/>
            <input type="number" id="id_producto" name="id_producto" required>
        </p>

        <p>
            <label for="ubicacion">Ubicación:</label><br/>
            <select id="ubicacion" name="ubicacion" required>
                <option value="">Seleccione</option>
                <option value="Bodega">Bodega</option>
                <option value="Local">Local</option>
            </select>
        </p>

        <p>
            <label for="stock_actual">Stock Actual:</label><br/>
            <input type="number" id="stock_actual" name="stock_actual" required>
        </p>

        <p>
            <label for="mensaje">Mensaje:</label><br/>
            <input type="text" id="mensaje" name="mensaje" required>
        </p>

        <p>
            <label for="leida">Leída:</label><br/>
            <select id="leida" name="leida" required>
                <option value="0" selected>0 - No</option>
                <option value="1">1 - Sí</option>
            </select>
        </p>

        <input type="submit" value="Guardar">
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
