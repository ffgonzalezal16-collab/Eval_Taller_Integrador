<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/_comun.php';
tienda_header($producto['nombre']);
$p = $producto;
?>
<p class="pequeno"><a href="<?php echo h(url_tienda('catalogo')); ?>">← Volver al catálogo</a></p>
<div class="ficha">
    <div class="foto-grande"><?php echo foto_producto($p); ?></div>
    <div>
        <div class="sobretitulo"><?php echo h($p['categoria']); ?> · SKU <?php echo h($p['codigo_sku']); ?></div>
        <h1><?php echo h($p['nombre']); ?></h1>
        <?php if ($p['stock_bodega'] > 0): ?><span class="chip">Stock disponible: <?php echo numero($p['stock_bodega']); ?> un.</span><?php else: ?><span class="chip chip-critico">Sin stock</span><?php endif; ?>
        <p><?php echo nl2br(h($p['descripcion'])); ?></p>
        <table class="especificaciones">
            <tr><td>Material</td><td><?php echo h($p['material'] ?: '—'); ?></td></tr>
            <tr><td>Capacidad</td><td><?php echo $p['capacidad_ml'] ? numero($p['capacidad_ml']) . ' ml' : '—'; ?></td></tr>
            <tr><td>Uso</td><td><?php echo h($p['uso'] ?: '—'); ?></td></tr>
            <tr><td>Precio unitario</td><td><strong><?php echo dinero($p['precio_unitario']); ?></strong> + IVA</td></tr>
            <?php if ($p['precio_mayorista'] > 0): ?>
            <tr><td>Precio por volumen</td><td><strong><?php echo dinero($p['precio_mayorista']); ?></strong> c/u desde <?php echo numero($p['cantidad_minima_mayorista']); ?> un.</td></tr>
            <?php endif; ?>
        </table>

        <?php if ($p['stock_bodega'] > 0): ?>
        <form class="cotizador" method="post" action="<?php echo h(url_tienda('agregar')); ?>" id="form-cot">
            <?php echo csrf_campo(); ?>
            <input type="hidden" name="id_producto" value="<?php echo (int) $p['id_producto']; ?>">
            <label for="cantidad">Cantidad</label>
            <div class="cantidad-fila">
                <input type="number" id="cantidad" name="cantidad" value="<?php echo (int) max(1, min($p['cantidad_minima_mayorista'] ?: 1, $p['stock_bodega'])); ?>" min="1" max="<?php echo (int) $p['stock_bodega']; ?>" required>
                <button class="btn btn-primario" type="submit">Agregar al carrito</button>
            </div>
            <div style="margin-top:12px">
                <div class="resumen-linea"><span>Precio unitario aplicado</span><span id="c-precio">—</span></div>
                <div class="resumen-linea"><span>Neto</span><span id="c-neto">—</span></div>
                <div class="resumen-linea"><span>IVA 19%</span><span id="c-iva">—</span></div>
                <div class="resumen-linea resumen-total"><span>Total</span><span id="c-total">—</span></div>
            </div>
        </form>
        <script>
        (function () {
            var u = <?php echo (float) $p['precio_unitario']; ?>, m = <?php echo (float) $p['precio_mayorista']; ?>, min = <?php echo (int) $p['cantidad_minima_mayorista']; ?>;
            var f = function (n) { return '$' + Math.round(n).toLocaleString('es-CL'); };
            function calc() {
                var q = parseInt(document.getElementById('cantidad').value, 10) || 0;
                var pr = (m > 0 && q >= min) ? m : u, neto = pr * q, iva = Math.round(neto * 0.19);
                document.getElementById('c-precio').textContent = f(pr);
                document.getElementById('c-neto').textContent = f(neto);
                document.getElementById('c-iva').textContent = f(iva);
                document.getElementById('c-total').textContent = f(neto + iva);
            }
            document.getElementById('cantidad').addEventListener('input', calc); calc();
        })();
        </script>
        <?php endif; ?>
    </div>
</div>
<?php tienda_footer(); ?>
