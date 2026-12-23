<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Actualizar Movimiento de Inventario</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Actualizar Movimiento de Inventario</h1>
    <form action="controlador.php?action=actualizar" method="POST">

        <input type="hidden" name="id_movimiento" value="<?php echo $movimientoInventario['id_movimiento']; ?>">

        <label for="id_producto">ID Producto:</label>
        <input type="number" id="id_producto" name="id_producto" value="<?php echo $movimientoInventario['id_producto']; ?>" required><br>

        <label for="id_usuario">ID Usuario:</label>
        <input type="number" id="id_usuario" name="id_usuario" value="<?php echo $movimientoInventario['id_usuario']; ?>" required><br>

        <p>
            <label for="tipo">Tipo:</label><br/>
            <select id="tipo" name="tipo" required>
                <option value="">Seleccione</option>
                <option value="Traspaso" <?php echo ($movimientoInventario['tipo'] == 'Traspaso') ? 'selected' : ''; ?>>Traspaso</option>
                <option value="Merma" <?php echo ($movimientoInventario['tipo'] == 'Merma') ? 'selected' : ''; ?>>Merma</option>
                <option value="Ajuste" <?php echo ($movimientoInventario['tipo'] == 'Ajuste') ? 'selected' : ''; ?>>Ajuste</option>
            </select>
        </p>

        <p>
            <label for="origen">Origen:</label><br/>
            <select id="origen" name="origen" required>
                <option value="">Seleccione</option>
                <option value="Bodega" <?php echo ($movimientoInventario['origen'] == 'Bodega') ? 'selected' : ''; ?>>Bodega</option>
                <option value="Local" <?php echo ($movimientoInventario['origen'] == 'Local') ? 'selected' : ''; ?>>Local</option>
                <option value="Externo" <?php echo ($movimientoInventario['origen'] == 'Externo') ? 'selected' : ''; ?>>Externo</option>
            </select>
        </p>

        <p>
            <label for="destino">Destino:</label><br/>
            <select id="destino" name="destino" required>
                <option value="">Seleccione</option>
                <option value="Bodega" <?php echo ($movimientoInventario['destino'] == 'Bodega') ? 'selected' : ''; ?>>Bodega</option>
                <option value="Local" <?php echo ($movimientoInventario['destino'] == 'Local') ? 'selected' : ''; ?>>Local</option>
                <option value="Baja" <?php echo ($movimientoInventario['destino'] == 'Baja') ? 'selected' : ''; ?>>Baja</option>
            </select>
        </p>

        <label for="cantidad">Cantidad:</label>
        <input type="number" id="cantidad" name="cantidad" value="<?php echo $movimientoInventario['cantidad']; ?>" required><br>

        <label for="motivo">Motivo:</label>
        <input type="text" id="motivo" name="motivo" value="<?php echo $movimientoInventario['motivo']; ?>"><br>

        <input type="submit" value="Actualizar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
