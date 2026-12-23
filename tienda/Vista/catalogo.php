<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/_comun.php';
tienda_header('Catálogo', empty($filtros['mayorista']) ? 'inicio' : 'volumen');
?>
<div class="encabezado-pagina">
    <div>
        <div class="sobretitulo">Catálogo</div>
        <h1><?php echo !empty($filtros['mayorista']) ? 'Compra por volumen' : 'Envases para tu negocio'; ?></h1>
        <p class="suave">Elige por material, capacidad o uso. Mientras más compras, menor es el precio por unidad.</p>
    </div>
</div>
<div class="explorador">
    <form class="filtros" method="get" action="<?php echo h(url_tienda('catalogo')); ?>">
        <input type="hidden" name="action" value="catalogo">
        <h3>Filtros</h3>
        <div class="campo"><label>Buscar</label><input type="search" name="q" value="<?php echo h($filtros['q']); ?>" placeholder="Nombre o SKU"></div>
        <div class="campo"><label>Categoría</label>
            <select name="categoria"><option value="">Todas</option>
            <?php foreach ($categorias as $c): ?><option value="<?php echo (int) $c['id_categoria']; ?>" <?php echo $filtros['categoria'] == $c['id_categoria'] ? 'selected' : ''; ?>><?php echo h($c['nombre']); ?></option><?php endforeach; ?>
            </select></div>
        <div class="campo"><label>Material</label>
            <select name="material"><option value="">Todos</option>
            <?php foreach ($materiales as $m): ?><option <?php echo $filtros['material'] === $m ? 'selected' : ''; ?>><?php echo h($m); ?></option><?php endforeach; ?>
            </select></div>
        <div class="campo"><label>Capacidad</label>
            <select name="capacidad"><option value="">Todas</option>
            <?php foreach (['a' => 'Hasta 300 ml', 'b' => '301 a 600 ml', 'c' => '601 ml a 1 L', 'd' => 'Más de 1 L'] as $k => $t): ?><option value="<?php echo $k; ?>" <?php echo $filtros['capacidad'] === $k ? 'selected' : ''; ?>><?php echo h($t); ?></option><?php endforeach; ?>
            </select></div>
        <div class="campo"><label>Uso</label>
            <select name="uso"><option value="">Todos</option>
            <?php foreach ($usos as $m): ?><option <?php echo $filtros['uso'] === $m ? 'selected' : ''; ?>><?php echo h($m); ?></option><?php endforeach; ?>
            </select></div>
        <label class="check"><input type="checkbox" name="stock" value="1" <?php echo $filtros['stock'] ? 'checked' : ''; ?>> Solo con stock</label>
        <label class="check"><input type="checkbox" name="mayorista" value="1" <?php echo $filtros['mayorista'] ? 'checked' : ''; ?>> Con precio por volumen</label>
        <div class="campo"><label>Ordenar por</label>
            <select name="orden">
                <option value="">Más recientes</option>
                <option value="precio_asc" <?php echo $filtros['orden'] === 'precio_asc' ? 'selected' : ''; ?>>Menor precio</option>
                <option value="precio_desc" <?php echo $filtros['orden'] === 'precio_desc' ? 'selected' : ''; ?>>Mayor precio</option>
                <option value="nombre" <?php echo $filtros['orden'] === 'nombre' ? 'selected' : ''; ?>>Nombre</option>
            </select></div>
        <button class="btn btn-primario btn-bloque" type="submit">Aplicar filtros</button>
        <p class="pequeno" style="margin-top:10px"><a href="<?php echo h(url_tienda('catalogo')); ?>">Limpiar filtros</a></p>
    </form>

    <section>
        <div class="resultados-barra"><span><?php echo count($productos); ?> producto(s)</span><span>Precios netos + IVA</span></div>
        <?php if (!$productos): ?>
            <div class="tarjeta">No encontramos productos con esos filtros.</div>
        <?php endif; ?>
        <div class="productos">
        <?php foreach ($productos as $p): ?>
            <article class="tarjeta-producto">
                <a class="foto" href="<?php echo h(url_tienda('producto', '&id=' . $p['id_producto'])); ?>"><?php echo foto_producto($p); ?></a>
                <div class="info">
                    <div class="meta"><?php echo h($p['categoria']); ?> · <?php echo h($p['codigo_sku']); ?></div>
                    <?php if ($p['stock_bodega'] > 0): ?><span class="chip">Stock disponible</span><?php else: ?><span class="chip chip-critico">Sin stock</span><?php endif; ?>
                    <h3><?php echo h($p['nombre']); ?></h3>
                    <div class="precio"><?php echo dinero($p['precio_unitario']); ?> <small>+ IVA · c/u</small></div>
                    <?php if ($p['precio_mayorista'] > 0): ?>
                        <div class="mayorista"><?php echo dinero($p['precio_mayorista']); ?> c/u</div>
                        <div class="desde">desde <?php echo numero($p['cantidad_minima_mayorista']); ?> unidades</div>
                    <?php endif; ?>
                    <a class="btn btn-primario" href="<?php echo h(url_tienda('producto', '&id=' . $p['id_producto'])); ?>">Ver producto</a>
                </div>
            </article>
        <?php endforeach; ?>
        </div>
    </section>
</div>
<?php tienda_footer(); ?>
