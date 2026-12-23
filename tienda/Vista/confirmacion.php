<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/_comun.php';
tienda_header('Confirmación');
$seg = (new Pedido_model())->seguimiento($venta, $envio);
?>
<div class="ticket tarjeta">
    <div class="ticket-cab">
        <div><div class="sobretitulo">Ticket de venta</div><h1><?php echo h(folio($venta['id_venta'])); ?></h1>
            <span class="suave"><?php echo h(fecha_hora($venta['fecha'])); ?> · <?php echo h($venta['tipo_documento']); ?></span></div>
        <div><?php echo badge_estado($venta['estado_pago']); ?> <?php echo badge_estado($venta['estado_pedido']); ?></div>
    </div>
    <p><strong><?php echo h($venta['razon_social']); ?></strong> · RUT <?php echo h($venta['rut_identificador']); ?></p>
    <table class="tabla">
        <thead><tr><th>Producto</th><th>Cant.</th><th>P. unit.</th><th>Subtotal</th></tr></thead>
        <tbody>
        <?php foreach ($detalle as $d): ?>
            <tr><td><?php echo h($d['nombre']); ?></td><td><?php echo numero($d['cantidad']); ?></td><td><?php echo dinero($d['precio_unitario']); ?></td><td><?php echo dinero($d['subtotal']); ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div class="resumen-linea"><span>Neto</span><span><?php echo dinero($venta['neto']); ?></span></div>
    <div class="resumen-linea"><span>IVA 19%</span><span><?php echo dinero($venta['iva']); ?></span></div>
    <div class="resumen-linea resumen-total"><span>Total</span><span><?php echo dinero($venta['total']); ?></span></div>
    <h3 style="margin-top:22px">Seguimiento</h3>
    <ul class="linea-tiempo">
        <?php foreach ($seg as $s): ?><li class="<?php echo h($s[2]); ?>"><strong><?php echo h($s[0]); ?></strong><?php echo h($s[1]); ?></li><?php endforeach; ?>
    </ul>
    <?php if ($venta['estado_pago'] === 'Pendiente'): ?>
        <p><a class="btn btn-primario" href="<?php echo h(url_tienda('pago', '&id=' . $venta['id_venta'])); ?>">Pagar ahora</a></p>
    <?php endif; ?>
    <p style="margin-top:16px"><a class="btn" href="<?php echo h(url('portal/Controlador/controlador.php?action=pedidos')); ?>">Mis pedidos</a>
       <a class="btn" href="<?php echo h(url_tienda('catalogo')); ?>">Seguir comprando</a></p>
</div>
<?php tienda_footer(); ?>
