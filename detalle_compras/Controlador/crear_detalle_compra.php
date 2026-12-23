<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Detalle de Compra</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Agregar Detalle de Compra</h1>
    <form action="controlador.php?action=insertar" method="POST">

        <p>
            <label for="id_compra">ID Compra:</label><br/>
            <input type="number" id="id_compra" name="id_compra" required>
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
            <label for="costo_unitario">Costo Unitario:</label><br/>
            <input type="number" step="0.01" id="costo_unitario" name="costo_unitario" required>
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
