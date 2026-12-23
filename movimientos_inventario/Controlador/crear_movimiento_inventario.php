<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Movimiento de Inventario</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Agregar Movimiento de Inventario</h1>
    <form action="controlador.php?action=insertar" method="POST">

        <p>
            <label for="id_producto">ID Producto:</label><br/>
            <input type="number" id="id_producto" name="id_producto" required>
        </p>

        <p>
            <label for="id_usuario">ID Usuario:</label><br/>
            <input type="number" id="id_usuario" name="id_usuario" required>
        </p>

        <p>
            <label for="tipo">Tipo:</label><br/>
            <select id="tipo" name="tipo" required>
                <option value="">Seleccione</option>
                <option value="Traspaso">Traspaso</option>
                <option value="Merma">Merma</option>
                <option value="Ajuste">Ajuste</option>
            </select>
        </p>

        <p>
            <label for="origen">Origen:</label><br/>
            <select id="origen" name="origen" required>
                <option value="">Seleccione</option>
                <option value="Bodega">Bodega</option>
                <option value="Local">Local</option>
                <option value="Externo">Externo</option>
            </select>
        </p>

        <p>
            <label for="destino">Destino:</label><br/>
            <select id="destino" name="destino" required>
                <option value="">Seleccione</option>
                <option value="Bodega">Bodega</option>
                <option value="Local">Local</option>
                <option value="Baja">Baja</option>
            </select>
        </p>

        <p>
            <label for="cantidad">Cantidad:</label><br/>
            <input type="number" id="cantidad" name="cantidad" required>
        </p>

        <p>
            <label for="motivo">Motivo:</label><br/>
            <input type="text" id="motivo" name="motivo">
        </p>

        <input type="submit" value="Guardar">
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
