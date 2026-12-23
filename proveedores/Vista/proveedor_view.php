<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]);
    require_once __DIR__ . '/../Modelo/modelo.php';
    $proveedorModel = new Proveedor_model();
    $proveedores = $proveedorModel->getProveedor();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Proveedores</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Lista de Proveedores</h1>
    <p><a href="../Controlador/controlador.php?action=agregar">+ Agregar Proveedor</a></p>

    <table border="1">
        <tr>
            <th>Id Proveedor</th>
            <th>RUT</th>
            <th>Razón Social</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($proveedores as $proveedor) : ?>
        <tr>
            <td><?php echo $proveedor['id_proveedor']; ?></td>
            <td><?php echo $proveedor['rut_identificador']; ?></td>
            <td><?php echo $proveedor['razon_social']; ?></td>
            <td><?php echo $proveedor['telefono']; ?></td>
            <td><?php echo $proveedor['email']; ?></td>
            <td><?php echo $proveedor['direccion']; ?></td>
            <td>
                <a href="../Controlador/controlador.php?action=editar&id=<?php echo $proveedor['id_proveedor']; ?>">Editar</a> |
                <a href="../Controlador/controlador.php?action=confirmar_eliminar&id=<?php echo $proveedor['id_proveedor']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php panel_fin_simple(); ?>
</body>
</html>
