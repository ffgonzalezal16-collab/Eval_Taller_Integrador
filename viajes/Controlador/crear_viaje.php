<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Viaje</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Agregar Viaje</h1>
    <form action="controlador.php?action=insertar" method="POST">

        <p>
            <label for="id_camion">ID Camión:</label><br/>
            <input type="number" id="id_camion" name="id_camion" required>
        </p>

        <p>
            <label for="id_usuario">ID Usuario (repartidor):</label><br/>
            <input type="number" id="id_usuario" name="id_usuario" required>
        </p>

        <p>
            <label for="fecha_salida">Fecha de Salida:</label><br/>
            <input type="datetime-local" id="fecha_salida" name="fecha_salida" value="<?php echo date('Y-m-d\TH:i'); ?>" required>
        </p>

        <p>
            <label for="fecha_regreso">Fecha de Regreso:</label><br/>
            <input type="datetime-local" id="fecha_regreso" name="fecha_regreso">
        </p>

        <p>
            <label for="estado">Estado:</label><br/>
            <select id="estado" name="estado" required>
                <option value="Programado" selected>Programado</option>
                <option value="En ruta">En ruta</option>
                <option value="Finalizado">Finalizado</option>
            </select>
        </p>

        <input type="submit" value="Guardar">
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
