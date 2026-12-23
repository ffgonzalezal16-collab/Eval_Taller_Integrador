<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Detalle de Venta</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Agregar Detalle de Venta</h1>
    <form action="controlador.php?action=insertar" method="POST">

        <p>
            <label for="id_venta">ID Venta:</label><br/>
            <input type="number" id="id_venta" name="id_venta" required>
        </p>

        <p>
            <label for="id_producto">ID Producto:</label><br/>
            <input type="number" id="id_producto" name="id_producto" required>
        </p>

        <p>
            <label for="cantidad">Cantidad:</label><br/>
            <input type="number" id="cantidad" name="cantidad" required>
        </p>

        <p>
            <label for="precio_unitario">Precio Unitario:</label><br/>
            <input type="number" step="0.01" id="precio_unitario" name="precio_unitario" required>
        </p>

        <p>
            <label for="subtotal">Subtotal:</label><br/>
            <input type="number" step="0.01" id="subtotal" name="subtotal" required>
        </p>

        <input type="submit" value="Guardar">
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
