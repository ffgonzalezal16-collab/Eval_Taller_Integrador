<?php
require_once __DIR__ . '/../../includes/layout.php';
panel_header('Resumen de ventas', 'dashboard');
$max = max(1, max(array_column($serie, 'monto')));
$w = 640; $hgt = 200; $n = count($serie); $bw = $w / $n;
?>
<div class="encabezado-pagina"><div><div class="sobretitulo">Administración</div><h1>Resumen de ventas</h1></div></div>
<div class="kpis">
    <div class="kpi"><div class="etiqueta">Ventas pagadas hoy</div><div class="valor"><?php echo dinero($k['hoy']['monto']); ?></div><div class="nota"><?php echo (int) $k['hoy']['n']; ?> pedido(s)</div></div>
    <div class="kpi"><div class="etiqueta">Ventas del mes</div><div class="valor"><?php echo dinero($k['mes']['monto']); ?></div><div class="nota"><?php echo (int) $k['mes']['n']; ?> pedido(s) · ticket prom. <?php echo dinero($k['mes']['prom']); ?></div></div>
    <div class="kpi"><div class="etiqueta">Por entregar</div><div class="valor"><?php echo (int) $k['por_entregar']; ?></div><div class="nota">pagados sin entregar · <?php echo (int) $enviosPend; ?> envío(s) abiertos</div></div>
    <div class="kpi <?php echo $critico ? 'alerta' : ''; ?>"><div class="etiqueta">Stock crítico</div><div class="valor"><?php echo count($critico); ?></div><div class="nota"><?php echo (int) $k['por_pagar']; ?> pedido(s) pendientes de pago</div></div>
</div>
<div class="grid-2">
    <div class="tarjeta">
        <h3>Ventas pagadas, últimos 14 días</h3>
        <svg class="grafico" viewBox="0 0 <?php echo $w; ?> <?php echo $hgt + 30; ?>" role="img" aria-label="Ventas por día">
            <?php foreach ($serie as $i => $d): $alto = $d['monto'] / $max * $hgt; ?>
                <rect x="<?php echo round($i * $bw + 6, 1); ?>" y="<?php echo round($hgt - $alto, 1); ?>" width="<?php echo round($bw - 12, 1); ?>" height="<?php echo round($alto, 1); ?>" rx="3" fill="#002858"><title><?php echo h(date('d-m', strtotime($d['dia'])) . ': ' . dinero($d['monto'])); ?></title></rect>
                <text x="<?php echo round($i * $bw + $bw / 2, 1); ?>" y="<?php echo $hgt + 16; ?>" text-anchor="middle"><?php echo h(date('d', strtotime($d['dia']))); ?></text>
            <?php endforeach; ?>
            <line x1="0" y1="<?php echo $hgt; ?>" x2="<?php echo $w; ?>" y2="<?php echo $hgt; ?>" stroke="#d3dbe6"/>
        </svg>
        <p class="pequeno suave">Máximo del período: <?php echo dinero($max > 1 ? $max : 0); ?></p>
    </div>
    <div class="tarjeta">
        <h3>Productos más vendidos</h3>
        <?php if (!$top): ?><p class="suave">Aún no hay ventas pagadas.</p><?php endif; ?>
        <table class="tabla"><tbody>
        <?php foreach ($top as $t): ?><tr><td><?php echo h($t['nombre']); ?></td><td class="derecha"><?php echo numero($t['unidades']); ?> un.</td><td class="derecha"><?php echo dinero($t['monto']); ?></td></tr><?php endforeach; ?>
        </tbody></table>
    </div>
</div>
<div class="tarjeta">
    <h3>Stock crítico</h3>
    <?php if (!$critico): ?><p class="suave">Todo sobre el mínimo.</p><?php else: ?>
    <table class="tabla"><thead><tr><th>Producto</th><th>Bodega</th><th>Local</th><th>Mínimo</th></tr></thead><tbody>
    <?php foreach ($critico as $p): ?><tr><td><?php echo h($p['nombre']); ?></td><td><?php echo numero($p['stock_bodega']); ?></td><td><?php echo numero($p['stock_local']); ?></td><td><?php echo numero($p['stock_minimo']); ?></td></tr><?php endforeach; ?>
    </tbody></table>
    <p style="margin-top:12px"><a class="btn btn-chico" href="<?php echo h(url('panel/Controlador/controlador.php?action=inventario')); ?>">Ir a inventario</a></p>
    <?php endif; ?>
</div>
<?php panel_footer(); ?>
