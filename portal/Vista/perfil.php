<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/_menu.php';
tienda_header('Mi portal');
$acc = function ($a) { return h(url('portal/Controlador/controlador.php?action=' . $a)); };
?>
<div class="encabezado-pagina"><div><div class="sobretitulo">Portal de cliente</div><h1><?php echo h($cliente['razon_social']); ?></h1></div></div>
<?php portal_menu('perfil'); ?>
<div class="grid-2">
    <div>
        <div class="tarjeta">
            <h3>Datos de la empresa</h3>
            <p class="suave pequeno">Estos datos no se pueden cambiar desde aquí. Si hay un error, escríbenos.</p>
            <div class="campo"><label>RUT</label><input class="solo-lectura" value="<?php echo h($cliente['rut_identificador']); ?>" readonly></div>
            <div class="campo"><label>Razón social</label><input class="solo-lectura" value="<?php echo h($cliente['razon_social']); ?>" readonly></div>
            <div class="campo"><label>Giro</label><input class="solo-lectura" value="<?php echo h($cliente['giro']); ?>" readonly></div>
        </div>
        <div class="tarjeta">
            <h3>Logo</h3>
            <div class="foto" style="max-width:200px;margin-bottom:12px"><?php echo $cliente['logo'] ? '<img src="' . h(url_imagen($cliente['logo'])) . '" alt="Logo">' : 'SIN LOGO'; ?></div>
            <form method="post" enctype="multipart/form-data" action="<?php echo $acc('guardar_logo'); ?>">
                <?php echo csrf_campo(); ?>
                <div class="campo"><input type="file" name="logo" accept="image/jpeg,image/png,image/webp" required><small>JPG, PNG o WEBP, máximo 2 MB.</small></div>
                <button class="btn" type="submit">Cambiar logo</button>
            </form>
        </div>
    </div>
    <div>
        <form class="tarjeta" method="post" action="<?php echo $acc('guardar_perfil'); ?>">
            <?php echo csrf_campo(); ?>
            <h3>Contacto y dirección</h3>
            <div class="campo"><label for="email_login">Correo de acceso (para iniciar sesión)</label><input type="email" id="email_login" name="email_login" value="<?php echo h($u['email']); ?>" required></div>
            <div class="campo"><label for="email_contacto">Correo de contacto</label><input type="email" id="email_contacto" name="email_contacto" value="<?php echo h($cliente['email']); ?>"></div>
            <div class="campo"><label for="telefono">Teléfono</label><input id="telefono" name="telefono" maxlength="30" value="<?php echo h($cliente['telefono']); ?>"></div>
            <div class="campo"><label for="direccion">Dirección de despacho</label><input id="direccion" name="direccion" maxlength="200" value="<?php echo h($cliente['direccion']); ?>"><small>Si cambias de sucursal, actualízala aquí. Los pedidos ya creados conservan su dirección original.</small></div>
            <button class="btn btn-primario" type="submit">Guardar cambios</button>
        </form>
        <form class="tarjeta" method="post" action="<?php echo $acc('cambiar_clave'); ?>" autocomplete="off">
            <?php echo csrf_campo(); ?>
            <h3>Cambiar contraseña</h3>
            <div class="campo"><label for="ca">Contraseña actual</label><input type="password" id="ca" name="clave_actual" required autocomplete="current-password"></div>
            <div class="campo"><label for="cn">Contraseña nueva</label><input type="password" id="cn" name="clave_nueva" minlength="8" required autocomplete="new-password"></div>
            <div class="campo"><label for="cc">Confirmar contraseña nueva</label><input type="password" id="cc" name="clave_confirmacion" minlength="8" required autocomplete="new-password"></div>
            <button class="btn btn-primario" type="submit">Cambiar contraseña</button>
        </form>
    </div>
</div>
<?php tienda_footer(); ?>
