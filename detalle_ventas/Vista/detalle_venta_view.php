<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]);
    require_once __DIR__ . '/../Modelo/modelo.php';
    $detalleVentaModel = new Detalle_venta_model();
    $detalleVentas = $detalleVentaModel->getDetalleVenta();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Detalles de Ventas</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Lista de Detalles de Ventas</h1>
    <p><a href="../Controlador/controlador.php?action=agregar">+ Agregar Detalle de Venta</a></p>

    <table border="1">
        <tr>
            <th>Id Detalle de Venta</th>
            <th>ID Venta</th>
            <th>ID Producto</th>
            <th>Cantidad</th>
            <th>Precio Unitario</th>
            <th>Subtotal</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($detalleVentas as $detalleVenta) : ?>
        <tr>
            <td><?php echo $detalleVenta['id_detalle_venta']; ?></td>
            <td><?php echo $detalleVenta['id_venta']; ?></td>
            <td><?php echo $detalleVenta['id_producto']; ?></td>
            <td><?php echo $detalleVenta['cantidad']; ?></td>
            <td><?php echo $detalleVenta['precio_unitario']; ?></td>
            <td><?php echo $detalleVenta['subtotal']; ?></td>
            <td>
                <a href="../Controlador/controlador.php?action=editar&id=<?php echo $detalleVenta['id_detalle_venta']; ?>">Editar</a> |
                <a href="../Controlador/controlador.php?action=confirmar_eliminar&id=<?php echo $detalleVenta['id_detalle_venta']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php panel_fin_simple(); ?>
</body>
</html>
