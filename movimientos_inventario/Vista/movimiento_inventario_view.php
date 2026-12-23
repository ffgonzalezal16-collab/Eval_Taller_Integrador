<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]);
    require_once __DIR__ . '/../Modelo/modelo.php';
    $movimientoInventarioModel = new Movimiento_inventario_model();
    $movimientosInventario = $movimientoInventarioModel->getMovimientoInventario();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Movimientos de Inventario</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Lista de Movimientos de Inventario</h1>
    <p><a href="../Controlador/controlador.php?action=agregar">+ Agregar Movimiento de Inventario</a></p>

    <table border="1">
        <tr>
            <th>Id Movimiento de Inventario</th>
            <th>ID Producto</th>
            <th>ID Usuario</th>
            <th>Tipo</th>
            <th>Origen</th>
            <th>Destino</th>
            <th>Cantidad</th>
            <th>Motivo</th>
            <th>Fecha</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($movimientosInventario as $movimientoInventario) : ?>
        <tr>
            <td><?php echo $movimientoInventario['id_movimiento']; ?></td>
            <td><?php echo $movimientoInventario['id_producto']; ?></td>
            <td><?php echo $movimientoInventario['id_usuario']; ?></td>
            <td><?php echo $movimientoInventario['tipo']; ?></td>
            <td><?php echo $movimientoInventario['origen']; ?></td>
            <td><?php echo $movimientoInventario['destino']; ?></td>
            <td><?php echo $movimientoInventario['cantidad']; ?></td>
            <td><?php echo $movimientoInventario['motivo']; ?></td>
            <td><?php echo $movimientoInventario['fecha']; ?></td>
            <td>
                <a href="../Controlador/controlador.php?action=editar&id=<?php echo $movimientoInventario['id_movimiento']; ?>">Editar</a> |
                <a href="../Controlador/controlador.php?action=confirmar_eliminar&id=<?php echo $movimientoInventario['id_movimiento']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php panel_fin_simple(); ?>
</body>
</html>
