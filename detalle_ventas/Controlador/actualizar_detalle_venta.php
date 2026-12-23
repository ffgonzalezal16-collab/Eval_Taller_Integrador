<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Actualizar Detalle de Venta</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Actualizar Detalle de Venta</h1>
    <form action="controlador.php?action=actualizar" method="POST">

        <input type="hidden" name="id_detalle_venta" value="<?php echo $detalleVenta['id_detalle_venta']; ?>">

        <label for="id_venta">ID Venta:</label>
        <input type="number" id="id_venta" name="id_venta" value="<?php echo $detalleVenta['id_venta']; ?>" required><br>

        <label for="id_producto">ID Producto:</label>
        <input type="number" id="id_producto" name="id_producto" value="<?php echo $detalleVenta['id_producto']; ?>" required><br>

        <label for="cantidad">Cantidad:</label>
        <input type="number" id="cantidad" name="cantidad" value="<?php echo $detalleVenta['cantidad']; ?>" required><br>

        <label for="precio_unitario">Precio Unitario:</label>
        <input type="number" step="0.01" id="precio_unitario" name="precio_unitario" value="<?php echo $detalleVenta['precio_unitario']; ?>" required><br>

        <label for="subtotal">Subtotal:</label>
        <input type="number" step="0.01" id="subtotal" name="subtotal" value="<?php echo $detalleVenta['subtotal']; ?>" required><br>

        <input type="submit" value="Actualizar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
