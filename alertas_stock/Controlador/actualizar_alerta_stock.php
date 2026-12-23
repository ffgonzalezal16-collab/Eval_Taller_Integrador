<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Actualizar Alerta de Stock</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Actualizar Alerta de Stock</h1>
    <form action="controlador.php?action=actualizar" method="POST">

        <input type="hidden" name="id_alerta" value="<?php echo $alertaStock['id_alerta']; ?>">

        <label for="id_producto">ID Producto:</label>
        <input type="number" id="id_producto" name="id_producto" value="<?php echo $alertaStock['id_producto']; ?>" required><br>

        <p>
            <label for="ubicacion">Ubicación:</label><br/>
            <select id="ubicacion" name="ubicacion" required>
                <option value="">Seleccione</option>
                <option value="Bodega" <?php echo ($alertaStock['ubicacion'] == 'Bodega') ? 'selected' : ''; ?>>Bodega</option>
                <option value="Local" <?php echo ($alertaStock['ubicacion'] == 'Local') ? 'selected' : ''; ?>>Local</option>
            </select>
        </p>

        <label for="stock_actual">Stock Actual:</label>
        <input type="number" id="stock_actual" name="stock_actual" value="<?php echo $alertaStock['stock_actual']; ?>" required><br>

        <label for="mensaje">Mensaje:</label>
        <input type="text" id="mensaje" name="mensaje" value="<?php echo $alertaStock['mensaje']; ?>" required><br>

        <p>
            <label for="leida">Leída:</label><br/>
            <select id="leida" name="leida" required>
                <option value="0" <?php echo ($alertaStock['leida'] == '0') ? 'selected' : ''; ?>>0 - No</option>
                <option value="1" <?php echo ($alertaStock['leida'] == '1') ? 'selected' : ''; ?>>1 - Sí</option>
            </select>
        </p>

        <input type="submit" value="Actualizar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
