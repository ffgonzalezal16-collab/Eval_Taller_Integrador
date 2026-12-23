<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/_menu.php';
tienda_header('Pedido ' . folio($venta['id_venta']));
?>
<p class="pequeno"><a href="<?php echo h(url('portal/Controlador/controlador.php?action=pedidos')); ?>">← Mis pedidos</a></p>
<div class="grid-2">
    <div class="tarjeta">
        <div class="ticket-cab"><div><div class="sobretitulo">Pedido</div><h1><?php echo h(folio($venta['id_venta'])); ?></h1><span class="suave"><?php echo h(fecha_hora($venta['fecha'])); ?> · <?php echo h($venta['tipo_documento']); ?></span></div>
        <div><?php echo badge_estado($venta['estado_pago']); ?></div></div>
        <table class="tabla">
            <thead><tr><th>Producto</th><th>Cant.</th><th>Subtotal</th></tr></thead>
            <tbody><?php foreach ($detalle as $d): ?><tr><td><?php echo h($d['nombre']); ?></td><td><?php echo numero($d['cantidad']); ?></td><td><?php echo dinero($d['subtotal']); ?></td></tr><?php endforeach; ?></tbody>
        </table>
        <div class="resumen-linea"><span>Neto</span><span><?php echo dinero($venta['neto']); ?></span></div>
        <div class="resumen-linea"><span>IVA 19%</span><span><?php echo dinero($venta['iva']); ?></span></div>
        <div class="resumen-linea resumen-total"><span>Total</span><span><?php echo dinero($venta['total']); ?></span></div>
        <?php if ($venta['estado_pago'] === 'Pendiente'): ?>
            <p style="margin-top:14px"><a class="btn btn-primario" href="<?php echo h(url('tienda/Controlador/controlador.php?action=pago&id=' . $venta['id_venta'])); ?>">Pagar ahora</a></p>
        <?php endif; ?>
    </div>
    <div class="tarjeta">
        <h3>Seguimiento</h3>
        <ul class="linea-tiempo">
            <?php foreach ($seg as $s): ?><li class="<?php echo h($s[2]); ?>"><strong><?php echo h($s[0]); ?></strong><?php echo h($s[1]); ?></li><?php endforeach; ?>
        </ul>
    </div>
</div>
<?php tienda_footer(); ?>
