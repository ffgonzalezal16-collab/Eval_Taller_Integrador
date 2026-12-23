<?php
require_once __DIR__ . '/../../includes/layout.php';
panel_header('Pedido ' . folio($venta['id_venta']), 'pedidos');
$act = h(url('panel/Controlador/controlador.php'));
$post = function ($accion) use ($act) { return $act . '?action=' . $accion; };
?>
<p class="pequeno"><a href="<?php echo $act; ?>?action=pedidos">← Pedidos</a></p>
<div class="grid-2">
    <div class="tarjeta">
        <div class="ticket-cab"><div><div class="sobretitulo">Pedido</div><h1><?php echo h(folio($venta['id_venta'])); ?></h1>
            <span class="suave"><?php echo h(fecha_hora($venta['fecha'])); ?> · <?php echo h($venta['tipo_documento']); ?></span></div>
            <div><?php echo badge_estado($venta['estado_pago']); ?> <?php if ($venta['estado_pago'] !== 'Anulado') echo badge_estado($venta['estado_pedido']); ?></div></div>
        <p><strong><?php echo h($venta['razon_social']); ?></strong> · RUT <?php echo h($venta['rut_identificador']); ?><br>
           <span class="suave"><?php echo h($venta['telefono']); ?> · <?php echo h($venta['email_cliente']); ?></span></p>
        <table class="tabla"><thead><tr><th>SKU</th><th>Producto</th><th>Cant.</th><th>Subtotal</th></tr></thead><tbody>
        <?php foreach ($detalle as $d): ?><tr><td><?php echo h($d['codigo_sku']); ?></td><td><?php echo h($d['nombre']); ?></td><td><?php echo numero($d['cantidad']); ?></td><td><?php echo dinero($d['subtotal']); ?></td></tr><?php endforeach; ?>
        </tbody></table>
        <div class="resumen-linea"><span>Neto</span><span><?php echo dinero($venta['neto']); ?></span></div>
        <div class="resumen-linea"><span>IVA</span><span><?php echo dinero($venta['iva']); ?></span></div>
        <div class="resumen-linea resumen-total"><span>Total</span><span><?php echo dinero($venta['total']); ?></span></div>
        <?php if ($pagos): ?><h3 style="margin-top:18px">Pagos</h3><table class="tabla"><tbody>
            <?php foreach ($pagos as $p): ?><tr><td><?php echo h(fecha_hora($p['fecha'])); ?></td><td><?php echo h($p['metodo']); ?></td><td><?php echo dinero($p['monto']); ?></td><td><?php echo badge_estado($p['estado']); ?></td></tr><?php endforeach; ?></tbody></table><?php endif; ?>
    </div>
    <div>
        <div class="tarjeta">
            <h3>Seguimiento</h3>
            <ul class="linea-tiempo"><?php foreach ($seg as $s): ?><li class="<?php echo h($s[2]); ?>"><strong><?php echo h($s[0]); ?></strong><?php echo h($s[1]); ?></li><?php endforeach; ?></ul>
        </div>
        <?php if ($venta['estado_pago'] === 'Pagado'): ?>
        <div class="tarjeta">
            <h3>Acciones</h3>
            <div class="acciones">
            <?php if ($venta['estado_pedido'] === 'En preparación'): ?>
                <form method="post" action="<?php echo $post('cambiar_estado'); ?>"><?php echo csrf_campo(); ?><input type="hidden" name="id_venta" value="<?php echo (int) $venta['id_venta']; ?>"><input type="hidden" name="estado" value="Listo para entrega"><button class="btn btn-primario" type="submit">Marcar listo para entrega</button></form>
            <?php elseif ($venta['estado_pedido'] === 'Listo para entrega' && !$envio): ?>
                <form method="post" action="<?php echo $post('cambiar_estado'); ?>"><?php echo csrf_campo(); ?><input type="hidden" name="id_venta" value="<?php echo (int) $venta['id_venta']; ?>"><input type="hidden" name="estado" value="Entregado"><button class="btn btn-primario" type="submit">Registrar retiro del cliente</button></form>
            <?php endif; ?>
            </div>
            <?php if (es_admin() && !$envio && $venta['estado_pedido'] !== 'Entregado'): ?>
                <form method="post" action="<?php echo $post('crear_envio'); ?>" style="margin-top:12px"><?php echo csrf_campo(); ?>
                    <input type="hidden" name="id_venta" value="<?php echo (int) $venta['id_venta']; ?>">
                    <div class="campo"><label>Crear despacho (usa la dirección del cliente)</label>
                    <select name="id_viaje"><option value="">Sin viaje por ahora</option><?php foreach ($viajes as $v): ?><option value="<?php echo (int) $v['id_viaje']; ?>">Viaje <?php echo (int) $v['id_viaje']; ?> · <?php echo h($v['patente']); ?> · <?php echo h($v['repartidor']); ?></option><?php endforeach; ?></select></div>
                    <button class="btn" type="submit">Crear despacho</button></form>
            <?php elseif (es_admin() && $envio && $envio['estado'] === 'Pendiente'): ?>
                <form method="post" action="<?php echo $post('asignar_viaje'); ?>" style="margin-top:12px"><?php echo csrf_campo(); ?>
                    <input type="hidden" name="id_envio" value="<?php echo (int) $envio['id_envio']; ?>"><input type="hidden" name="id_venta" value="<?php echo (int) $venta['id_venta']; ?>"><input type="hidden" name="volver" value="pedido">
                    <div class="campo"><label>Asignar a viaje</label><select name="id_viaje"><?php foreach ($viajes as $v): ?><option value="<?php echo (int) $v['id_viaje']; ?>" <?php echo $envio['id_viaje'] == $v['id_viaje'] ? 'selected' : ''; ?>>Viaje <?php echo (int) $v['id_viaje']; ?> · <?php echo h($v['patente']); ?> · <?php echo h($v['repartidor']); ?></option><?php endforeach; ?></select></div>
                    <button class="btn" type="submit">Asignar</button></form>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        <?php if (es_admin() && $venta['estado_pago'] !== 'Anulado' && $venta['estado_pedido'] !== 'Entregado'): ?>
        <div class="tarjeta"><h3>Anular pedido</h3><p class="suave pequeno">Repone el stock y elimina el despacho si aún no sale.</p>
            <form method="post" action="<?php echo $post('anular'); ?>" onsubmit="return confirm('¿Anular este pedido?');"><?php echo csrf_campo(); ?><input type="hidden" name="id_venta" value="<?php echo (int) $venta['id_venta']; ?>"><button class="btn btn-peligro" type="submit">Anular pedido</button></form></div>
        <?php endif; ?>
    </div>
</div>
<?php panel_footer(); ?>
