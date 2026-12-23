<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Actualizar Venta</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Actualizar Venta</h1>
    <form action="controlador.php?action=actualizar" method="POST">

        <input type="hidden" name="id_venta" value="<?php echo $venta['id_venta']; ?>">

        <label for="id_cliente">ID Cliente:</label>
        <input type="number" id="id_cliente" name="id_cliente" value="<?php echo $venta['id_cliente']; ?>" required><br>

        <label for="id_usuario">ID Usuario:</label>
        <input type="number" id="id_usuario" name="id_usuario" value="<?php echo $venta['id_usuario']; ?>" required><br>

        <p>
            <label for="tipo_documento">Tipo de Documento:</label><br/>
            <select id="tipo_documento" name="tipo_documento" required>
                <option value="Boleta" <?php echo ($venta['tipo_documento'] == 'Boleta') ? 'selected' : ''; ?>>Boleta</option>
                <option value="Factura" <?php echo ($venta['tipo_documento'] == 'Factura') ? 'selected' : ''; ?>>Factura</option>
            </select>
        </p>

        <p>
            <label for="estado_pago">Estado de Pago:</label><br/>
            <select id="estado_pago" name="estado_pago" required>
                <option value="Pagado" <?php echo ($venta['estado_pago'] == 'Pagado') ? 'selected' : ''; ?>>Pagado</option>
                <option value="Pendiente" <?php echo ($venta['estado_pago'] == 'Pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                <option value="Anulado" <?php echo ($venta['estado_pago'] == 'Anulado') ? 'selected' : ''; ?>>Anulado</option>
            </select>
        </p>

        <p>
            <label for="estado_pedido">Estado del Pedido:</label><br/>
            <select id="estado_pedido" name="estado_pedido" required>
                <option value="Pendiente" <?php echo ($venta['estado_pedido'] == 'Pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                <option value="En preparación" <?php echo ($venta['estado_pedido'] == 'En preparación') ? 'selected' : ''; ?>>En preparación</option>
                <option value="Listo para entrega" <?php echo ($venta['estado_pedido'] == 'Listo para entrega') ? 'selected' : ''; ?>>Listo para entrega</option>
                <option value="Entregado" <?php echo ($venta['estado_pedido'] == 'Entregado') ? 'selected' : ''; ?>>Entregado</option>
            </select>
        </p>

        <label for="total">Total:</label>
        <input type="number" step="0.01" id="total" name="total" value="<?php echo $venta['total']; ?>" required><br>

        <input type="submit" value="Actualizar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
