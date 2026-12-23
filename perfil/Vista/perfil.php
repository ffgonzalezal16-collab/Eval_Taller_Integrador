<?php
require_once __DIR__ . '/../../includes/layout.php';
panel_header('Mi perfil', 'perfil');
$acc = function ($a) { return h(url('perfil/Controlador/controlador.php?action=' . $a)); };
?>
<div class="encabezado-pagina"><div><div class="sobretitulo">Mi cuenta</div><h1>Mi perfil</h1>
    <p class="suave"><?php echo h($usuario['nombre_rol']); ?> · el rol lo asigna el SuperAdmin y no se cambia desde aquí.</p></div></div>
<div class="grid-2">
    <div>
        <div class="tarjeta">
            <h3>Foto</h3>
            <div class="foto" style="max-width:180px;margin-bottom:12px"><?php echo $usuario['foto'] ? '<img src="' . h(url_imagen($usuario['foto'])) . '" alt="Foto de perfil">' : h(strtoupper(substr($usuario['nombre'], 0, 1) . substr($usuario['apellido'], 0, 1))); ?></div>
            <form method="post" enctype="multipart/form-data" action="<?php echo $acc('foto'); ?>">
                <?php echo csrf_campo(); ?>
                <div class="campo"><input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required><small>JPG, PNG o WEBP, máximo 2 MB.</small></div>
                <button class="btn" type="submit">Cambiar foto</button>
            </form>
        </div>
        <form class="tarjeta" method="post" action="<?php echo $acc('clave'); ?>" autocomplete="off">
            <?php echo csrf_campo(); ?>
            <h3>Cambiar contraseña</h3>
            <div class="campo"><label for="ca">Contraseña actual</label><input type="password" id="ca" name="clave_actual" required autocomplete="current-password"></div>
            <div class="campo"><label for="cn">Contraseña nueva</label><input type="password" id="cn" name="clave_nueva" minlength="8" required autocomplete="new-password"></div>
            <div class="campo"><label for="cc">Confirmar contraseña nueva</label><input type="password" id="cc" name="clave_confirmacion" minlength="8" required autocomplete="new-password"></div>
            <button class="btn btn-primario" type="submit">Cambiar contraseña</button>
        </form>
    </div>
    <form class="tarjeta" method="post" action="<?php echo $acc('guardar'); ?>">
        <?php echo csrf_campo(); ?>
        <h3>Mis datos</h3>
        <div class="fila-campos">
            <div class="campo"><label for="nombre">Nombre</label><input id="nombre" name="nombre" maxlength="100" value="<?php echo h($usuario['nombre']); ?>" required></div>
            <div class="campo"><label for="apellido">Apellido</label><input id="apellido" name="apellido" maxlength="100" value="<?php echo h($usuario['apellido']); ?>" required></div>
        </div>
        <div class="campo"><label for="email">Correo (para iniciar sesión)</label><input type="email" id="email" name="email" value="<?php echo h($usuario['email']); ?>" required></div>
        <div class="campo"><label for="telefono">Teléfono</label><input id="telefono" name="telefono" maxlength="100" value="<?php echo h($usuario['telefono']); ?>"></div>
        <button class="btn btn-primario" type="submit">Guardar cambios</button>
    </form>
</div>
<?php panel_footer(); ?>
