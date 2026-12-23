<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Venta</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Agregar Venta</h1>
    <form action="controlador.php?action=insertar" method="POST">

        <p>
            <label for="id_cliente">ID Cliente:</label><br/>
            <input type="number" id="id_cliente" name="id_cliente" required>
        </p>

        <p>
            <label for="id_usuario">ID Usuario:</label><br/>
            <input type="number" id="id_usuario" name="id_usuario" required>
        </p>

        <p>
            <label for="tipo_documento">Tipo de Documento:</label><br/>
            <select id="tipo_documento" name="tipo_documento" required>
                <option value="Boleta">Boleta</option>
                <option value="Factura" selected>Factura</option>
            </select>
        </p>

        <p>
            <label for="estado_pago">Estado de Pago:</label><br/>
            <select id="estado_pago" name="estado_pago" required>
                <option value="Pagado" selected>Pagado</option>
                <option value="Pendiente">Pendiente</option>
                <option value="Anulado">Anulado</option>
            </select>
        </p>

        <p>
            <label for="estado_pedido">Estado del Pedido:</label><br/>
            <select id="estado_pedido" name="estado_pedido" required>
                <option value="Pendiente" selected>Pendiente</option>
                <option value="En preparación">En preparación</option>
                <option value="Listo para entrega">Listo para entrega</option>
                <option value="Entregado">Entregado</option>
            </select>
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
