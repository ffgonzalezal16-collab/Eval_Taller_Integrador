<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1]); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Usuario</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Agregar Usuario</h1>
    <form action="controlador.php?action=insertar" method="POST">

        <p>
            <label for="id_rol">Rol:</label><br/>
            <select id="id_rol" name="id_rol" required>
                <option value="">Seleccione</option>
                <?php
                    $roles = [
                        1 => "1 - SuperAdmin",
                        2 => "2 - Admin",
                        3 => "3 - Vendedor",
                        4 => "4 - Bodeguero",
                        5 => "5 - Repartidor",
                        6 => "6 - Cajero",
                        7 => "7 - Cliente"
                    ];
                    foreach ($roles as $id => $texto) {
                        echo "<option value='$id'>$texto</option>";
                    }
                ?>
            </select>
        </p>
        
        <p>
            <label for="id_cliente">ID Cliente (solo si el rol es Cliente):</label><br/>
            <input type="number" id="id_cliente" name="id_cliente">
        </p>

        <p>
            <label for="nombre">Nombre:</label><br/>
            <input type="text" id="nombre" name="nombre" required>
        </p>

        <p>
            <label for="apellido">Apellido:</label><br/>
            <input type="text" id="apellido" name="apellido" required>
        </p>

        <p>
            <label>Género:</label><br/>
            <input type="radio" id="hombre" name="genero" value="hombre" required>
            <label for="hombre">Hombre</label>
            
            <input type="radio" id="mujer" name="genero" value="mujer" required>
            <label for="mujer">Mujer</label>
        </p>

        <p>
            <label for="fecha_nacimiento">Fecha de nacimiento:</label><br/>
            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>
        </p>

        <p>
            <label for="email">Email:</label><br/>
            <input type="email" id="email" name="email" required>
        </p>

        <p>
            <label for="telefono">Teléfono:</label><br/>
            <input type="text" id="telefono" name="telefono" required>
        </p>
        
        <p>
            <label for="password">Contraseña:</label><br/>
            <input type="password" id="password" name="password" required>
        </p>

        <p>
            <label for="estado">Estado:</label><br/>
            <select id="estado" name="estado" required>
                <option value="1">Activo (1)</option>
                <option value="0">Inactivo (0)</option>
            </select>
        </p>

        <input type="submit" value="Guardar">
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>