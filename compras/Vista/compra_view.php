<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]);
    require_once __DIR__ . '/../Modelo/modelo.php';
    $compraModel = new Compra_model();
    $compras = $compraModel->getCompra();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Compras</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Lista de Compras</h1>
    <p><a href="../Controlador/controlador.php?action=agregar">+ Agregar Compra</a></p>

    <table border="1">
        <tr>
            <th>Id Compra</th>
            <th>ID Proveedor</th>
            <th>ID Usuario</th>
            <th>Número de Factura</th>
            <th>Total</th>
            <th>Fecha</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($compras as $compra) : ?>
        <tr>
            <td><?php echo $compra['id_compra']; ?></td>
            <td><?php echo $compra['id_proveedor']; ?></td>
            <td><?php echo $compra['id_usuario']; ?></td>
            <td><?php echo $compra['num_factura']; ?></td>
            <td><?php echo $compra['total']; ?></td>
            <td><?php echo $compra['fecha']; ?></td>
            <td>
                <a href="../Controlador/controlador.php?action=editar&id=<?php echo $compra['id_compra']; ?>">Editar</a> |
                <a href="../Controlador/controlador.php?action=confirmar_eliminar&id=<?php echo $compra['id_compra']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php panel_fin_simple(); ?>
</body>
</html>
