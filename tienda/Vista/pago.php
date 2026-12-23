<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/_comun.php';
tienda_header('Pago');
$textos = ['Webpay' => 'Pago con tarjeta', 'Transferencia' => 'Transferencia bancaria', 'PayPal' => 'Pagar con PayPal'];
?>
<div class="pasos"><span class="paso hecho">1 · Carrito</span><span class="paso hecho">2 · Entrega</span><span class="paso activo">3 · Pago</span><span class="paso">4 · Confirmación</span></div>
<div class="pasarela">
    <div class="pasarela-cab"><?php echo h($metodo); ?> · <?php echo h($textos[$metodo]); ?> (simulado)</div>
    <div class="pasarela-cuerpo">
        <p>Pedido <strong><?php echo h(folio($venta['id_venta'])); ?></strong></p>
        <div class="resumen-linea"><span>Neto</span><span><?php echo dinero($venta['neto']); ?></span></div>
        <div class="resumen-linea"><span>IVA</span><span><?php echo dinero($venta['iva']); ?></span></div>
        <div class="resumen-linea resumen-total"><span>Total a pagar</span><span><?php echo dinero($venta['total']); ?></span></div>
        <?php if ($intentos): ?><p class="pequeno suave">Intentos anteriores: <?php echo count($intentos); ?> (rechazados).</p><?php endif; ?>
        <p class="suave pequeno">Esta pantalla simula el resultado del banco. Elige qué respuesta quieres probar.</p>
        <form method="post" action="<?php echo h(url_tienda('pagar')); ?>">
            <?php echo csrf_campo(); ?>
            <input type="hidden" name="id_venta" value="<?php echo (int) $venta['id_venta']; ?>">
            <input type="hidden" name="metodo" value="<?php echo h($metodo); ?>">
            <button class="btn btn-primario btn-bloque" name="resultado" value="aprobar" type="submit">Aprobar pago</button>
            <button class="btn btn-peligro btn-bloque" name="resultado" value="rechazar" type="submit" style="margin-top:8px">Rechazar pago</button>
        </form>
        <p class="pequeno" style="margin-top:14px">Cambiar medio:
            <?php foreach (['Webpay', 'Transferencia', 'PayPal'] as $m): if ($m === $metodo) { continue; } ?>
                <a href="<?php echo h(url_tienda('pago', '&id=' . $venta['id_venta'] . '&metodo=' . $m)); ?>"><?php echo $m; ?></a>
            <?php endforeach; ?>
        </p>
        <form method="post" action="<?php echo h(url_tienda('cancelar')); ?>" onsubmit="return confirm('¿Cancelar el pedido?');">
            <?php echo csrf_campo(); ?><input type="hidden" name="id_venta" value="<?php echo (int) $venta['id_venta']; ?>">
            <button class="btn btn-chico" type="submit">Cancelar pedido</button>
        </form>
    </div>
</div>
<?php tienda_footer(); ?>
