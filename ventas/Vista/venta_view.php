<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]);
    require_once __DIR__ . '/../Modelo/modelo.php';
    $ventaModel = new Venta_model();
    $ventas = $ventaModel->getVenta();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Ventas</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Lista de Ventas</h1>
    <p><a href="../Controlador/controlador.php?action=agregar">+ Agregar Venta</a></p>

    <table border="1">
        <tr>
            <th>Id Venta</th>
            <th>ID Cliente</th>
            <th>ID Usuario</th>
            <th>Tipo de Documento</th>
            <th>Estado de Pago</th>
            <th>Estado del Pedido</th>
            <th>Total</th>
            <th>Fecha</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($ventas as $venta) : ?>
        <tr>
            <td><?php echo $venta['id_venta']; ?></td>
            <td><?php echo $venta['id_cliente']; ?></td>
            <td><?php echo $venta['id_usuario']; ?></td>
            <td><?php echo $venta['tipo_documento']; ?></td>
            <td><?php echo $venta['estado_pago']; ?></td>
            <td><?php echo $venta['estado_pedido']; ?></td>
            <td><?php echo $venta['total']; ?></td>
            <td><?php echo $venta['fecha']; ?></td>
            <td>
                <a href="../Controlador/controlador.php?action=editar&id=<?php echo $venta['id_venta']; ?>">Editar</a> |
                <a href="../Controlador/controlador.php?action=confirmar_eliminar&id=<?php echo $venta['id_venta']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php panel_fin_simple(); ?>
</body>
</html>
