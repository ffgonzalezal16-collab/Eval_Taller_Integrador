<?php require_once __DIR__ . '/../../includes/layout.php'; cabeza_html('Iniciar sesión', 'pagina-simple'); ?>
<div class="tarjeta-centro">
    <a class="marca" href="<?php echo h(url('tienda/Controlador/controlador.php?action=catalogo')); ?>"><img class="logo" src="<?php echo h(url('assets/img/logo-eval.png')); ?>" alt="Eval" width="117" height="34"></a>
    <h1>Iniciar sesión</h1>
    <p class="suave">Accede a tu portal de cliente o al panel interno de Eval.</p>

    <?php mostrar_flash(); ?>

    <form method="post" action="<?php echo h(url('login/Controlador/controlador.php?action=entrar')); ?>">
        <?php echo csrf_campo(); ?>
        <input type="hidden" name="volver" value="<?php echo h($volver ?? ''); ?>">
        <div class="campo">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" required autofocus autocomplete="username">
        </div>
        <div class="campo">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">
        </div>
        <button class="btn btn-primario btn-bloque" type="submit">Ingresar</button>
    </form>
    <p class="pequeno" style="margin-top:16px"><a href="<?php echo h(url('tienda/Controlador/controlador.php?action=catalogo')); ?>">← Volver a la tienda</a></p>

    <details class="cuentas-prueba">
        <summary>Cuentas de prueba (borrar antes de publicar)</summary>
        <p>admin@eval.cl · Admin123 (Admin)<br>
        bodega@eval.cl · Bodega123 (Bodeguero)<br>
        reparto@eval.cl · Reparto123 (Repartidor)<br>
        mesaverde@cliente.cl · Cliente123 (Cliente)</p>
    </details>
</div>
</body>
</html>
