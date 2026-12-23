<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Actualizar Viaje</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Actualizar Viaje</h1>
    <form action="controlador.php?action=actualizar" method="POST">

        <input type="hidden" name="id_viaje" value="<?php echo $viaje['id_viaje']; ?>">

        <label for="id_camion">ID Camión:</label>
        <input type="number" id="id_camion" name="id_camion" value="<?php echo $viaje['id_camion']; ?>" required><br>

        <label for="id_usuario">ID Usuario (repartidor):</label>
        <input type="number" id="id_usuario" name="id_usuario" value="<?php echo $viaje['id_usuario']; ?>" required><br>

        <label for="fecha_salida">Fecha de Salida:</label>
        <input type="datetime-local" id="fecha_salida" name="fecha_salida" value="<?php echo $viaje['fecha_salida'] ? date('Y-m-d\TH:i', strtotime($viaje['fecha_salida'])) : ''; ?>" required><br>

        <label for="fecha_regreso">Fecha de Regreso:</label>
        <input type="datetime-local" id="fecha_regreso" name="fecha_regreso" value="<?php echo $viaje['fecha_regreso'] ? date('Y-m-d\TH:i', strtotime($viaje['fecha_regreso'])) : ''; ?>"><br>

        <p>
            <label for="estado">Estado:</label><br/>
            <select id="estado" name="estado" required>
                <option value="Programado" <?php echo ($viaje['estado'] == 'Programado') ? 'selected' : ''; ?>>Programado</option>
                <option value="En ruta" <?php echo ($viaje['estado'] == 'En ruta') ? 'selected' : ''; ?>>En ruta</option>
                <option value="Finalizado" <?php echo ($viaje['estado'] == 'Finalizado') ? 'selected' : ''; ?>>Finalizado</option>
            </select>
        </p>

        <input type="submit" value="Actualizar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
