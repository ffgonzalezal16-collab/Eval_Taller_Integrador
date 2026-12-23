<?php
require_once __DIR__ . '/../../includes/layout.php';
panel_header('Mis entregas', 'repartidor');
$act = h(url('panel/Controlador/controlador.php'));
?>
<div class="encabezado-pagina"><div><div class="sobretitulo">Reparto</div><h1>Mis entregas</h1></div></div>
<?php if (!$viajes): ?><div class="tarjeta">No tienes viajes asignados por ahora.</div><?php endif; ?>
<?php foreach ($viajes as $v): $envs = $detalleViajes[$v['id_viaje']]; ?>
<div class="tarjeta">
    <div class="ticket-cab"><div><h3>Viaje <?php echo (int) $v['id_viaje']; ?> · camión <?php echo h($v['patente']); ?></h3><?php echo badge_estado($v['estado']); ?></div>
    <?php if ($v['estado'] === 'Programado'): ?>
        <form method="post" action="<?php echo $act; ?>?action=salir_ruta"><?php echo csrf_campo(); ?><input type="hidden" name="id_viaje" value="<?php echo (int) $v['id_viaje']; ?>"><button class="btn btn-primario" type="submit">Salir a ruta</button></form>
    <?php endif; ?></div>
    <?php if (!$envs): ?><p class="suave">Todavía no hay envíos en este viaje.</p><?php endif; ?>
    <?php foreach ($envs as $e): ?>
    <div class="entrega">
        <?php if ($e['estado'] === 'En ruta'): ?><div class="sobretitulo">En camino a</div><?php else: ?><div class="sobretitulo"><?php echo h($e['estado']); ?></div><?php endif; ?>
        <div class="destino"><?php echo h($e['direccion_entrega']); ?></div>
        <div class="suave"><?php echo h($e['razon_social']); ?> · <?php echo h($e['telefono']); ?> · <?php echo h(folio($e['id_venta'])); ?></div>
        <ul><?php foreach ($e['productos'] as $p): ?><li>Entregar: producto n° <?php echo (int) $p['id_producto']; ?> · <?php echo h($p['nombre']); ?> × <?php echo numero($p['cantidad']); ?></li><?php endforeach; ?></ul>
        <?php if ($e['estado'] === 'En ruta'): ?>
        <div class="acciones">
            <form method="post" action="<?php echo $act; ?>?action=entregar"><?php echo csrf_campo(); ?><input type="hidden" name="id_envio" value="<?php echo (int) $e['id_envio']; ?>"><button class="btn btn-primario" type="submit">Marcar entregado</button></form>
            <form method="post" action="<?php echo $act; ?>?action=no_entregado"><?php echo csrf_campo(); ?><input type="hidden" name="id_envio" value="<?php echo (int) $e['id_envio']; ?>"><button class="btn btn-peligro" type="submit">No se pudo entregar</button></form>
        </div>
        <?php elseif ($e['estado'] === 'Pendiente'): ?><span class="pequeno suave">El pedido aún no está listo en bodega.</span><?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>
<?php endforeach; ?>
<?php panel_footer(); ?>
