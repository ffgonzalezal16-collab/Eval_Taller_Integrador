<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Actualizar Proveedor</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Actualizar Proveedor</h1>
    <form action="controlador.php?action=actualizar" method="POST">

        <input type="hidden" name="id_proveedor" value="<?php echo $proveedor['id_proveedor']; ?>">

        <label for="rut_identificador">RUT:</label>
        <input type="text" id="rut_identificador" name="rut_identificador" value="<?php echo $proveedor['rut_identificador']; ?>" required><br>

        <label for="razon_social">Razón Social:</label>
        <input type="text" id="razon_social" name="razon_social" value="<?php echo $proveedor['razon_social']; ?>" required><br>

        <label for="telefono">Teléfono:</label>
        <input type="text" id="telefono" name="telefono" value="<?php echo $proveedor['telefono']; ?>"><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo $proveedor['email']; ?>"><br>

        <label for="direccion">Dirección:</label>
        <input type="text" id="direccion" name="direccion" value="<?php echo $proveedor['direccion']; ?>"><br>

        <input type="submit" value="Actualizar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
