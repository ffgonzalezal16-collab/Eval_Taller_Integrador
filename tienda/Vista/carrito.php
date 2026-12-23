<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/_comun.php';
tienda_header('Carrito');
?>
<div class="encabezado-pagina"><div><div class="sobretitulo">Compra</div><h1>Tu carrito</h1></div></div>
<?php if (!$c['lineas']): ?>
    <div class="tarjeta">Tu carrito está vacío. <a href="<?php echo h(url_tienda('catalogo')); ?>">Ver el catálogo</a></div>
<?php else: ?>
<div class="carrito-grid">
    <form class="tarjeta" method="post" action="<?php echo h(url_tienda('actualizar_carrito')); ?>">
        <?php echo csrf_campo(); ?>
        <?php foreach ($c['lineas'] as $l): $p = $l['p']; ?>
        <div class="linea-carrito">
            <div class="foto"><?php echo foto_producto($p); ?></div>
            <div>
                <strong><?php echo h($p['nombre']); ?></strong><br>
                <span class="suave pequeno">SKU <?php echo h($p['codigo_sku']); ?> · <?php echo dinero($l['precio']); ?> c/u + IVA
                <?php if ($p['precio_mayorista'] > 0 && $l['cantidad'] >= $p['cantidad_minima_mayorista']): ?> · <span class="mayorista">precio por volumen</span><?php endif; ?></span><br>
                <input type="number" name="cantidad[<?php echo (int) $p['id_producto']; ?>]" value="<?php echo (int) $l['cantidad']; ?>" min="0" max="<?php echo (int) $p['stock_bodega']; ?>" aria-label="Cantidad">
                <button class="btn btn-chico btn-peligro" type="submit" form="quitar-<?php echo (int) $p['id_producto']; ?>">Quitar</button>
            </div>
            <div><strong><?php echo dinero($l['subtotal']); ?></strong></div>
        </div>
        <?php endforeach; ?>
        <button class="btn" type="submit" style="margin-top:10px">Actualizar cantidades</button>
    </form>
    <?php foreach ($c['lineas'] as $l): ?>
        <form id="quitar-<?php echo (int) $l['p']['id_producto']; ?>" method="post" action="<?php echo h(url_tienda('quitar')); ?>"><?php echo csrf_campo(); ?><input type="hidden" name="id_producto" value="<?php echo (int) $l['p']['id_producto']; ?>"></form>
    <?php endforeach; ?>

    <aside class="tarjeta">
        <h3>Resumen</h3>
        <div class="resumen-linea"><span>Neto</span><span><?php echo dinero($c['neto']); ?></span></div>
        <div class="resumen-linea"><span>IVA 19%</span><span><?php echo dinero($c['iva']); ?></span></div>
        <div class="resumen-linea resumen-total"><span>Total</span><span><?php echo dinero($c['total']); ?></span></div>
        <p style="margin-top:16px"><a class="btn btn-primario btn-bloque" href="<?php echo h(url_tienda('checkout')); ?>">Continuar con la compra</a></p>
        <p class="pequeno"><a href="<?php echo h(url_tienda('catalogo')); ?>">Seguir comprando</a></p>
    </aside>
</div>
<?php endif; ?>
<?php tienda_footer(); ?>
