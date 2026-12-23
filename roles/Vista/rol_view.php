<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1]);
    require_once __DIR__ . '/../Modelo/modelo.php';
    $rolModel = new Rol_model();
    $roles = $rolModel->getRol();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Roles</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Lista de Roles</h1>
    <p><a href="../Controlador/controlador.php?action=agregar">+ Agregar Rol</a></p>

    <table border="1">
        <tr>
            <th>Id Rol</th>
            <th>Nombre del Rol</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($roles as $rol) : ?>
        <tr>
            <td><?php echo $rol['id_rol']; ?></td>
            <td><?php echo $rol['nombre_rol']; ?></td>
            <td>
                <a href="../Controlador/controlador.php?action=editar&id=<?php echo $rol['id_rol']; ?>">Editar</a> |
                <a href="../Controlador/controlador.php?action=confirmar_eliminar&id=<?php echo $rol['id_rol']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php panel_fin_simple(); ?>
</body>
</html>
