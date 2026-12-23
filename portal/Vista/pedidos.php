<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/_menu.php';
tienda_header('Mis pedidos');
?>
<div class="encabezado-pagina"><div><div class="sobretitulo">Portal de cliente</div><h1>Mis pedidos</h1></div></div>
<?php portal_menu('pedidos'); ?>
<?php if (!$lista): ?>
    <div class="tarjeta">Aún no tienes pedidos. <a href="<?php echo h(url('tienda/Controlador/controlador.php?action=catalogo')); ?>">Ver catálogo</a></div>
<?php else: ?>
<div class="tarjeta tabla-scroll">
<table class="tabla">
    <thead><tr><th>Pedido</th><th>Fecha</th><th>Total</th><th>Pago</th><th>Estado</th><th>Entrega</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($lista as $v): ?>
        <tr>
            <td><?php echo h(folio($v['id_venta'])); ?></td>
            <td><?php echo h(fecha_hora($v['fecha'])); ?></td>
            <td><?php echo dinero($v['total']); ?></td>
            <td><?php echo badge_estado($v['estado_pago']); ?></td>
            <td><?php echo $v['estado_pago'] === 'Anulado' ? '—' : badge_estado($v['estado_pedido']); ?></td>
            <td><?php echo $v['id_envio'] ? 'Despacho' : 'Retiro en bodega'; ?></td>
            <td><a class="btn btn-chico" href="<?php echo h(url('portal/Controlador/controlador.php?action=pedido&id=' . $v['id_venta'])); ?>">Ver</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
<?php tienda_footer(); ?>
