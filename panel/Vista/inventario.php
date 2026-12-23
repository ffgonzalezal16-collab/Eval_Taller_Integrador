<?php
require_once __DIR__ . '/../../includes/layout.php';
panel_header('Inventario', 'inventario');
$act = h(url('panel/Controlador/controlador.php'));
$opts = function () use ($productos) { foreach ($productos as $p) { echo '<option value="' . (int) $p['id_producto'] . '">' . h($p['codigo_sku'] . ' · ' . $p['nombre']) . '</option>'; } };
?>
<div class="encabezado-pagina"><div><div class="sobretitulo">Bodega</div><h1>Inventario</h1></div>
<a class="btn" href="<?php echo h(url('productos/Controlador/controlador.php')); ?>">Administrar productos</a></div>

<?php if ($alertas): ?>
<div class="tarjeta"><h3>Alertas de stock</h3>
    <?php foreach ($alertas as $a): ?>
        <form method="post" action="<?php echo $act; ?>?action=alerta_leida" class="acciones" style="margin-bottom:6px"><?php echo csrf_campo(); ?>
            <input type="hidden" name="id_alerta" value="<?php echo (int) $a['id_alerta']; ?>">
            <span class="chip chip-critico"><?php echo h($a['ubicacion']); ?></span> <span><?php echo h($a['mensaje']); ?> (quedan <?php echo numero($a['stock_actual']); ?>)</span>
            <button class="btn btn-chico" type="submit">Marcar leída</button></form>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="tarjeta tabla-scroll"><h3>Productos y stock</h3>
<table class="tabla"><thead><tr><th>SKU</th><th>Producto</th><th>Categoría</th><th>Bodega</th><th>Local</th><th>Mínimo</th><th>Estado</th></tr></thead><tbody>
<?php foreach ($productos as $p): $crit = $p["stock_bodega"] <= $p["stock_minimo"]; ?>
    <tr><td><?php echo h($p['codigo_sku']); ?></td><td><?php echo h($p['nombre']); ?></td><td><?php echo h($p['categoria']); ?></td>
        <td><?php echo numero($p['stock_bodega']); ?></td><td><?php echo numero($p['stock_local']); ?></td><td><?php echo numero($p['stock_minimo']); ?></td>
        <td><?php echo $crit ? '<span class="chip chip-critico">Crítico</span>' : '<span class="chip">OK</span>'; ?></td></tr>
<?php endforeach; ?>
</tbody></table></div>

<div class="grid-2">
    <form class="tarjeta" method="post" action="<?php echo $act; ?>?action=recepcion"><?php echo csrf_campo(); ?>
        <h3>Recepción de mercadería</h3>
        <div class="campo"><label>Proveedor</label><select name="id_proveedor" required><?php foreach ($proveedores as $pr): ?><option value="<?php echo (int) $pr['id_proveedor']; ?>"><?php echo h($pr['razon_social']); ?></option><?php endforeach; ?></select></div>
        <div class="campo"><label>N° de factura</label><input name="num_factura" maxlength="50" required></div>
        <div class="campo"><label>Producto</label><select name="id_producto" required><?php $opts(); ?></select></div>
        <div class="fila-campos"><div class="campo"><label>Cantidad</label><input type="number" name="cantidad" min="1" required></div>
        <div class="campo"><label>Costo unitario (neto)</label><input type="number" name="costo_unitario" min="1" step="0.01" required></div></div>
        <button class="btn btn-primario" type="submit">Registrar recepción</button>
        <p class="pequeno suave">Suma las unidades al stock de bodega.</p>
    </form>
    <form class="tarjeta" method="post" action="<?php echo $act; ?>?action=movimiento"><?php echo csrf_campo(); ?>
        <h3>Traspaso o merma</h3>
        <div class="campo"><label>Producto</label><select name="id_producto" required><?php $opts(); ?></select></div>
        <div class="fila-campos"><div class="campo"><label>Tipo</label><select name="tipo"><option>Traspaso</option><option>Merma</option></select></div>
        <div class="campo"><label>Sale de</label><select name="origen"><option>Bodega</option><option>Local</option></select></div></div>
        <div class="campo"><label>Cantidad</label><input type="number" name="cantidad" min="1" required><small>Traspaso: va al otro lugar. Merma: se da de baja.</small></div>
        <div class="campo"><label>Motivo</label><input name="motivo" maxlength="255" required></div>
        <button class="btn btn-primario" type="submit">Registrar</button>
    </form>
</div>

<div class="grid-2">
    <div class="tarjeta"><h3>Últimos movimientos</h3><table class="tabla"><tbody>
        <?php foreach ($movs as $m): ?><tr><td><?php echo h(fecha_hora($m['fecha'])); ?></td><td><?php echo h($m['tipo']); ?></td><td><?php echo h($m['nombre']); ?></td><td><?php echo h($m['origen'] . ' → ' . $m['destino']); ?></td><td><?php echo numero($m['cantidad']); ?></td></tr><?php endforeach; ?>
        <?php if (!$movs): ?><tr><td class="suave">Sin movimientos.</td></tr><?php endif; ?></tbody></table></div>
    <div class="tarjeta"><h3>Últimas compras</h3><table class="tabla"><tbody>
        <?php foreach ($compras as $c): ?><tr><td><?php echo h(fecha_hora($c['fecha'])); ?></td><td><?php echo h($c['razon_social']); ?></td><td>Fact. <?php echo h($c['num_factura']); ?></td><td><?php echo dinero($c['total']); ?></td></tr><?php endforeach; ?>
        <?php if (!$compras): ?><tr><td class="suave">Sin compras.</td></tr><?php endif; ?></tbody></table></div>
</div>
<?php panel_footer(); ?>
