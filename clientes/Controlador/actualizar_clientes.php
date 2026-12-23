<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Actualizar Cliente</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Actualizar Cliente</h1>
    <form action="controlador.php?action=actualizar" method="POST">

        <input type="hidden" name="id_cliente" value="<?php echo $cliente['id_cliente']; ?>">
        
        <label for="rut_identificador">RUT:</label>
        <input type="text" name="rut_identificador" value="<?php echo $cliente['rut_identificador']; ?>" required><br>

        <label for="razon_social">Razón Social:</label>
        <input type="text" name="razon_social" value="<?php echo $cliente['razon_social']; ?>" required><br>

        <label for="giro">Giro:</label>
        <input type="text" name="giro" value="<?php echo $cliente['giro']; ?>" ><br>

        <label for="telefono">Teléfono:</label>
        <input type="text" name="telefono" value="<?php echo $cliente['telefono']; ?>" ><br>

        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo $cliente['email']; ?>" ><br>
        
        <label for="direccion">Dirección:</label>
        <input type="text" name="direccion" value="<?php echo $cliente['direccion']; ?>" ><br>



        <input type="submit" value="Actualizar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>