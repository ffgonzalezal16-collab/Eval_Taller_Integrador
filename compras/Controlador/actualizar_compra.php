<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Actualizar Compra</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Actualizar Compra</h1>
    <form action="controlador.php?action=actualizar" method="POST">

        <input type="hidden" name="id_compra" value="<?php echo $compra['id_compra']; ?>">

        <label for="id_proveedor">ID Proveedor:</label>
        <input type="number" id="id_proveedor" name="id_proveedor" value="<?php echo $compra['id_proveedor']; ?>" required><br>

        <label for="id_usuario">ID Usuario:</label>
        <input type="number" id="id_usuario" name="id_usuario" value="<?php echo $compra['id_usuario']; ?>" required><br>

        <label for="num_factura">Número de Factura:</label>
        <input type="text" id="num_factura" name="num_factura" value="<?php echo $compra['num_factura']; ?>" required><br>

        <label for="total">Total:</label>
        <input type="number" step="0.01" id="total" name="total" value="<?php echo $compra['total']; ?>" required><br>

        <input type="submit" value="Actualizar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
