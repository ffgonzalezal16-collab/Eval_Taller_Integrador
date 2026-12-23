<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Compra</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Agregar Compra</h1>
    <form action="controlador.php?action=insertar" method="POST">

        <p>
            <label for="id_proveedor">ID Proveedor:</label><br/>
            <input type="number" id="id_proveedor" name="id_proveedor" required>
        </p>

        <p>
            <label for="id_usuario">ID Usuario:</label><br/>
            <input type="number" id="id_usuario" name="id_usuario" required>
        </p>

        <p>
            <label for="num_factura">Número de Factura:</label><br/>
            <input type="text" id="num_factura" name="num_factura" required>
        </p>

        <p>
            <label for="total">Total:</label><br/>
            <input type="number" step="0.01" id="total" name="total" value="0" required>
        </p>

        <input type="submit" value="Guardar">
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
