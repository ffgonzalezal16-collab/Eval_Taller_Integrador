<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Camión</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Agregar Camión</h1>
    <form action="controlador.php?action=insertar" method="POST">

        <p>
            <label for="patente">Patente:</label><br/>
            <input type="text" id="patente" name="patente" required>
        </p>

        <p>
            <label for="descripcion">Descripción:</label><br/>
            <input type="text" id="descripcion" name="descripcion">
        </p>

        <p>
            <label for="estado">Estado:</label><br/>
            <select id="estado" name="estado" required>
                <option value="Disponible" selected>Disponible</option>
                <option value="En ruta">En ruta</option>
            </select>
        </p>

        <input type="submit" value="Guardar">
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
