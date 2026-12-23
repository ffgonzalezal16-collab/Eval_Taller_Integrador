<?php
require_once __DIR__ . '/../../includes/layout.php';
panel_header('Pedidos', 'pedidos');
$act = h(url('panel/Controlador/controlador.php'));
?>
<div class="encabezado-pagina"><div><div class="sobretitulo">Operación</div><h1>Pedidos</h1></div></div>
<form class="tarjeta fila-campos" method="get" action="<?php echo $act; ?>">
    <input type="hidden" name="action" value="pedidos">
    <div class="campo"><label>Buscar</label><input name="q" value="<?php echo h($filtros['q']); ?>" placeholder="Cliente, RUT o N° de pedido"></div>
    <div class="campo"><label>Pago</label><select name="pago"><option value="">Todos</option><?php foreach (['Pendiente', 'Pagado', 'Anulado'] as $e): ?><option <?php echo $filtros['pago'] === $e ? 'selected' : ''; ?>><?php echo $e; ?></option><?php endforeach; ?></select></div>
    <div class="campo"><label>Estado del pedido</label><select name="estado"><option value="">Todos</option><?php foreach (['Pendiente', 'En preparación', 'Listo para entrega', 'Entregado'] as $e): ?><option <?php echo $filtros['estado'] === $e ? 'selected' : ''; ?>><?php echo $e; ?></option><?php endforeach; ?></select></div>
    <div class="campo"><label>&nbsp;</label><button class="btn btn-primario" type="submit">Filtrar</button></div>
</form>
<div class="tarjeta tabla-scroll">
<table class="tabla">
    <thead><tr><th>Pedido</th><th>Fecha</th><th>Cliente</th><th>Total</th><th>Pago</th><th>Estado</th><th>Entrega</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($lista as $v): ?>
        <tr><td><?php echo h(folio($v['id_venta'])); ?></td><td><?php echo h(fecha_hora($v['fecha'])); ?></td><td><?php echo h($v['razon_social']); ?></td>
            <td><?php echo dinero($v['total']); ?></td><td><?php echo badge_estado($v['estado_pago']); ?></td>
            <td><?php echo $v['estado_pago'] === 'Anulado' ? '—' : badge_estado($v['estado_pedido']); ?></td>
            <td><?php echo $v['id_envio'] ? 'Despacho · ' . h($v['estado_envio']) : 'Retiro'; ?></td>
            <td><a class="btn btn-chico" href="<?php echo $act; ?>?action=pedido&id=<?php echo (int) $v['id_venta']; ?>">Abrir</a></td></tr>
    <?php endforeach; ?>
    <?php if (!$lista): ?><tr><td colspan="8" class="suave">Sin resultados.</td></tr><?php endif; ?>
    </tbody>
</table>
</div>
<?php panel_footer(); ?>
