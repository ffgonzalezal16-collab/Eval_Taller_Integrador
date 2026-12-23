<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]);
    require_once __DIR__ . '/../Modelo/modelo.php';
    $viajeModel = new Viaje_model();
    $viajes = $viajeModel->getViaje();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Viajes</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Lista de Viajes</h1>
    <p><a href="../Controlador/controlador.php?action=agregar">+ Agregar Viaje</a></p>

    <table border="1">
        <tr>
            <th>Id Viaje</th>
            <th>ID Camión</th>
            <th>ID Usuario (repartidor)</th>
            <th>Fecha de Salida</th>
            <th>Fecha de Regreso</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($viajes as $viaje) : ?>
        <tr>
            <td><?php echo $viaje['id_viaje']; ?></td>
            <td><?php echo $viaje['id_camion']; ?></td>
            <td><?php echo $viaje['id_usuario']; ?></td>
            <td><?php echo $viaje['fecha_salida']; ?></td>
            <td><?php echo $viaje['fecha_regreso']; ?></td>
            <td><?php echo $viaje['estado']; ?></td>
            <td>
                <a href="../Controlador/controlador.php?action=editar&id=<?php echo $viaje['id_viaje']; ?>">Editar</a> |
                <a href="../Controlador/controlador.php?action=confirmar_eliminar&id=<?php echo $viaje['id_viaje']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php panel_fin_simple(); ?>
</body>
</html>
