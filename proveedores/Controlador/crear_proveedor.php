<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Proveedor</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Agregar Proveedor</h1>
    <form action="controlador.php?action=insertar" method="POST">

        <p>
            <label for="rut_identificador">RUT:</label><br/>
            <input type="text" id="rut_identificador" name="rut_identificador" required>
        </p>

        <p>
            <label for="razon_social">Razón Social:</label><br/>
            <input type="text" id="razon_social" name="razon_social" required>
        </p>

        <p>
            <label for="telefono">Teléfono:</label><br/>
            <input type="text" id="telefono" name="telefono">
        </p>

        <p>
            <label for="email">Email:</label><br/>
            <input type="email" id="email" name="email">
        </p>

        <p>
            <label for="direccion">Dirección:</label><br/>
            <input type="text" id="direccion" name="direccion">
        </p>

        <input type="submit" value="Guardar">
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
