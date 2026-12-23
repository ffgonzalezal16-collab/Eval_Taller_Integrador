<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Actualizar Detalle de Compra</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Actualizar Detalle de Compra</h1>
    <form action="controlador.php?action=actualizar" method="POST">

        <input type="hidden" name="id_detalle_compra" value="<?php echo $detalleCompra['id_detalle_compra']; ?>">

        <label for="id_compra">ID Compra:</label>
        <input type="number" id="id_compra" name="id_compra" value="<?php echo $detalleCompra['id_compra']; ?>" required><br>

        <label for="id_producto">ID Producto:</label>
        <input type="number" id="id_producto" name="id_producto" value="<?php echo $detalleCompra['id_producto']; ?>" required><br>

        <label for="cantidad">Cantidad:</label>
        <input type="number" id="cantidad" name="cantidad" value="<?php echo $detalleCompra['cantidad']; ?>" required><br>

        <label for="costo_unitario">Costo Unitario:</label>
        <input type="number" step="0.01" id="costo_unitario" name="costo_unitario" value="<?php echo $detalleCompra['costo_unitario']; ?>" required><br>

        <label for="subtotal">Subtotal:</label>
        <input type="number" step="0.01" id="subtotal" name="subtotal" value="<?php echo $detalleCompra['subtotal']; ?>" required><br>

        <input type="submit" value="Actualizar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
