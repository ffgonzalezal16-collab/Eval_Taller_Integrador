<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]);
    require_once __DIR__ . '/../Modelo/modelo.php';
    $alertaStockModel = new Alerta_stock_model();
    $alertasStock = $alertaStockModel->getAlertaStock();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Alertas de Stock</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Lista de Alertas de Stock</h1>
    <p><a href="../Controlador/controlador.php?action=agregar">+ Agregar Alerta de Stock</a></p>

    <table border="1">
        <tr>
            <th>Id Alerta de Stock</th>
            <th>ID Producto</th>
            <th>Ubicación</th>
            <th>Stock Actual</th>
            <th>Mensaje</th>
            <th>Leída</th>
            <th>Fecha</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($alertasStock as $alertaStock) : ?>
        <tr>
            <td><?php echo $alertaStock['id_alerta']; ?></td>
            <td><?php echo $alertaStock['id_producto']; ?></td>
            <td><?php echo $alertaStock['ubicacion']; ?></td>
            <td><?php echo $alertaStock['stock_actual']; ?></td>
            <td><?php echo $alertaStock['mensaje']; ?></td>
            <td><?php echo $alertaStock['leida']; ?></td>
            <td><?php echo $alertaStock['fecha']; ?></td>
            <td>
                <a href="../Controlador/controlador.php?action=editar&id=<?php echo $alertaStock['id_alerta']; ?>">Editar</a> |
                <a href="../Controlador/controlador.php?action=confirmar_eliminar&id=<?php echo $alertaStock['id_alerta']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php panel_fin_simple(); ?>
</body>
</html>
