<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Actualizar Usuario</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Actualizar Usuario</h1>
    <form action="controlador.php?action=actualizar" method="POST">

        <input type="hidden" name="id_usuario" value="<?php echo $usuario['id_usuario']; ?>">

        <p>
            <label for="id_rol">ID Rol</label><br/>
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
                        $selected = ($usuario['id_rol'] == $id) ? "selected" : "";
                        echo "<option value='$id' $selected>$texto</option>";
                    }
                ?>
            </select>
        </p>
        
        <label for="id_cliente">ID Cliente (solo si el rol es Cliente):</label>
        <input type="number" id="id_cliente" name="id_cliente" value="<?php echo $usuario['id_cliente']; ?>"><br>

        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>" required><br>

        <label for="apellido">Apellido:</label>
        <input type="text" name="apellido" value="<?php echo $usuario['apellido']; ?>" required><br>

        <p>
            <label for="genero">Género</label><br/>
            <input type="radio" name="genero" value="hombre" <?php echo ($usuario['genero'] == 'hombre') ? 'checked' : ''; ?> required>
            <label>Hombre</label>
             
            <input type="radio" name="genero" value="mujer" <?php echo ($usuario['genero'] == 'mujer') ? 'checked' : ''; ?> required>
            <label>Mujer</label>
        </p>

        <label for="fecha_nacimiento">Fecha de nacimiento:</label>
        <input type="date" name="fecha_nacimiento" value="<?php echo $usuario['fecha_nacimiento']; ?>" required><br>

        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo $usuario['email']; ?>" required><br>

        <label for="telefono">Teléfono:</label>
        <input type="text" name="telefono" value="<?php echo $usuario['telefono']; ?>" required><br>
        
        <label for="password">Contraseña:</label>
        <input type="password" name="password" placeholder="Dejar vacío para no cambiarla" autocomplete="new-password"><br>

        <p>
            <label for="estado">Estado</label><br/>
            <select id="estado" name="estado" required>
                <option value="1" <?php echo ($usuario['estado'] == 1) ? 'selected' : ''; ?>>1 - Activo</option>
                <option value="0" <?php echo ($usuario['estado'] == 0) ? 'selected' : ''; ?>>0 - Inactivo</option>
            </select>
        </p>

        <input type="submit" value="Actualizar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>