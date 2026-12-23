<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]);
    require_once __DIR__ . '/../Modelo/modelo.php';
    $detalleCompraModel = new Detalle_compra_model();
    $detalleCompras = $detalleCompraModel->getDetalleCompra();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Detalles de Compras</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Lista de Detalles de Compras</h1>
    <p><a href="../Controlador/controlador.php?action=agregar">+ Agregar Detalle de Compra</a></p>

    <table border="1">
        <tr>
            <th>Id Detalle de Compra</th>
            <th>ID Compra</th>
            <th>ID Producto</th>
            <th>Cantidad</th>
            <th>Costo Unitario</th>
            <th>Subtotal</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($detalleCompras as $detalleCompra) : ?>
        <tr>
            <td><?php echo $detalleCompra['id_detalle_compra']; ?></td>
            <td><?php echo $detalleCompra['id_compra']; ?></td>
            <td><?php echo $detalleCompra['id_producto']; ?></td>
            <td><?php echo $detalleCompra['cantidad']; ?></td>
            <td><?php echo $detalleCompra['costo_unitario']; ?></td>
            <td><?php echo $detalleCompra['subtotal']; ?></td>
            <td>
                <a href="../Controlador/controlador.php?action=editar&id=<?php echo $detalleCompra['id_detalle_compra']; ?>">Editar</a> |
                <a href="../Controlador/controlador.php?action=confirmar_eliminar&id=<?php echo $detalleCompra['id_detalle_compra']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php panel_fin_simple(); ?>
</body>
</html>
