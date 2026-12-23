<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]);
    require_once __DIR__ . '/../Modelo/modelo.php';
    $camionModel = new Camion_model();
    $camiones = $camionModel->getCamion();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Camiones</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Lista de Camiones</h1>
    <p><a href="../Controlador/controlador.php?action=agregar">+ Agregar Camión</a></p>

    <table border="1">
        <tr>
            <th>Id Camión</th>
            <th>Patente</th>
            <th>Descripción</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($camiones as $camion) : ?>
        <tr>
            <td><?php echo $camion['id_camion']; ?></td>
            <td><?php echo $camion['patente']; ?></td>
            <td><?php echo $camion['descripcion']; ?></td>
            <td><?php echo $camion['estado']; ?></td>
            <td>
                <a href="../Controlador/controlador.php?action=editar&id=<?php echo $camion['id_camion']; ?>">Editar</a> |
                <a href="../Controlador/controlador.php?action=confirmar_eliminar&id=<?php echo $camion['id_camion']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php panel_fin_simple(); ?>
</body>
</html>
