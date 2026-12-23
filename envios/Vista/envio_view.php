<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]);
    require_once __DIR__ . '/../Modelo/modelo.php';
    $envioModel = new Envio_model();
    $envios = $envioModel->getEnvio();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Envíos</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Lista de Envíos</h1>
    <p><a href="../Controlador/controlador.php?action=agregar">+ Agregar Envío</a></p>

    <table border="1">
        <tr>
            <th>Id Envío</th>
            <th>ID Venta</th>
            <th>ID Viaje (opcional)</th>
            <th>Dirección de Entrega</th>
            <th>Estado</th>
            <th>Fecha de Entrega</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($envios as $envio) : ?>
        <tr>
            <td><?php echo $envio['id_envio']; ?></td>
            <td><?php echo $envio['id_venta']; ?></td>
            <td><?php echo $envio['id_viaje']; ?></td>
            <td><?php echo $envio['direccion_entrega']; ?></td>
            <td><?php echo $envio['estado']; ?></td>
            <td><?php echo $envio['fecha_entrega']; ?></td>
            <td>
                <a href="../Controlador/controlador.php?action=editar&id=<?php echo $envio['id_envio']; ?>">Editar</a> |
                <a href="../Controlador/controlador.php?action=confirmar_eliminar&id=<?php echo $envio['id_envio']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php panel_fin_simple(); ?>
</body>
</html>
