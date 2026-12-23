<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]);
    require_once __DIR__ . '/../Modelo/modelo.php';
    $clienteModel = new cliente_model();
    $clientes = $clienteModel->getCliente();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Clientes</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Lista de Clientes</h1>  
    <p><a href="../Controlador/controlador.php?action=agregar">+ Agregar Cliente</a></p>

    <table border="1">
        <tr>
            <th>Id Cliente</th>
            <th>Rut</th>
            <th>Razón Social</th>
            <th>Giro</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($clientes as $cliente) : ?>
        <tr>
            <td><?php echo $cliente['id_cliente']; ?></td>
            <td><?php echo $cliente['rut_identificador']; ?></td>
            <td><?php echo $cliente['razon_social']; ?></td>
            <td><?php echo $cliente['giro']; ?></td>
            <td><?php echo $cliente['telefono']; ?></td>
            <td><?php echo $cliente['email']; ?></td>
            <td><?php echo $cliente['direccion']; ?></td>
            <td>
                <a href="../Controlador/controlador.php?action=editar&id=<?php echo $cliente['id_cliente']; ?>">Editar</a> |
                <a href="../Controlador/controlador.php?action=confirmar_eliminar&id=<?php echo $cliente['id_cliente']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php panel_fin_simple(); ?>
</body>
</html>