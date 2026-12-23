<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Actualizar Envío</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Actualizar Envío</h1>
    <form action="controlador.php?action=actualizar" method="POST">

        <input type="hidden" name="id_envio" value="<?php echo $envio['id_envio']; ?>">

        <label for="id_venta">ID Venta:</label>
        <input type="number" id="id_venta" name="id_venta" value="<?php echo $envio['id_venta']; ?>" required><br>

        <label for="id_viaje">ID Viaje (opcional):</label>
        <input type="number" id="id_viaje" name="id_viaje" value="<?php echo $envio['id_viaje']; ?>"><br>

        <label for="direccion_entrega">Dirección de Entrega:</label>
        <input type="text" id="direccion_entrega" name="direccion_entrega" value="<?php echo $envio['direccion_entrega']; ?>" required><br>

        <p>
            <label for="estado">Estado:</label><br/>
            <select id="estado" name="estado" required>
                <option value="Pendiente" <?php echo ($envio['estado'] == 'Pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                <option value="En ruta" <?php echo ($envio['estado'] == 'En ruta') ? 'selected' : ''; ?>>En ruta</option>
                <option value="Entregado" <?php echo ($envio['estado'] == 'Entregado') ? 'selected' : ''; ?>>Entregado</option>
                <option value="No entregado" <?php echo ($envio['estado'] == 'No entregado') ? 'selected' : ''; ?>>No entregado</option>
            </select>
        </p>

        <label for="fecha_entrega">Fecha de Entrega:</label>
        <input type="datetime-local" id="fecha_entrega" name="fecha_entrega" value="<?php echo $envio['fecha_entrega'] ? date('Y-m-d\TH:i', strtotime($envio['fecha_entrega'])) : ''; ?>"><br>

        <input type="submit" value="Actualizar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
