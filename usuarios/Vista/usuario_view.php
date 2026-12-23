<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1]);
    require_once __DIR__ . '/../Modelo/modelo.php';
    $usuarioModel = new Usuario_model();
    $usuarios = $usuarioModel->getUsuario();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuarios</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Lista de Usuarios</h1>
    <p><a href="../Controlador/controlador.php?action=agregar">+ Agregar Usuario</a></p>

    <table border="1">
        <tr>
            <th>Id Usuario</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Genero</th>
            <th>Fecha de nacimiento</th>
            <th>Email</th>
            <th>Telefono</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($usuarios as $usuario) : ?>
        <tr>
            <td><?php echo $usuario['id_usuario']; ?></td>
            <td><?php echo $usuario['nombre']; ?></td>
            <td><?php echo $usuario['apellido']; ?></td>
            <td><?php echo $usuario['genero']; ?></td>
            <td><?php echo $usuario['fecha_nacimiento']; ?></td>
            <td><?php echo $usuario['email']; ?></td>
            <td><?php echo $usuario['telefono']; ?></td>
            <td>
                <a href="../Controlador/controlador.php?action=editar&id=<?php echo $usuario['id_usuario']; ?>">Editar</a> |
                <a href="../Controlador/controlador.php?action=confirmar_eliminar&id=<?php echo $usuario['id_usuario']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php panel_fin_simple(); ?>
</body>
</html>