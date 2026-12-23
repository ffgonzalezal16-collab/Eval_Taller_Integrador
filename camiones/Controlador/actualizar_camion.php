<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Actualizar Camión</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Actualizar Camión</h1>
    <form action="controlador.php?action=actualizar" method="POST">

        <input type="hidden" name="id_camion" value="<?php echo $camion['id_camion']; ?>">

        <label for="patente">Patente:</label>
        <input type="text" id="patente" name="patente" value="<?php echo $camion['patente']; ?>" required><br>

        <label for="descripcion">Descripción:</label>
        <input type="text" id="descripcion" name="descripcion" value="<?php echo $camion['descripcion']; ?>"><br>

        <p>
            <label for="estado">Estado:</label><br/>
            <select id="estado" name="estado" required>
                <option value="Disponible" <?php echo ($camion['estado'] == 'Disponible') ? 'selected' : ''; ?>>Disponible</option>
                <option value="En ruta" <?php echo ($camion['estado'] == 'En ruta') ? 'selected' : ''; ?>>En ruta</option>
            </select>
        </p>

        <input type="submit" value="Actualizar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
