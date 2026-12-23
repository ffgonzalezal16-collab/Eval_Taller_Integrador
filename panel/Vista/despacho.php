<?php
require_once __DIR__ . '/../../includes/layout.php';
panel_header('Despacho', 'despacho');
$act = h(url('panel/Controlador/controlador.php'));
?>
<div class="encabezado-pagina"><div><div class="sobretitulo">Logística</div><h1>Despacho</h1></div></div>
<div class="grid-2">
    <form class="tarjeta" method="post" action="<?php echo $act; ?>?action=crear_viaje"><?php echo csrf_campo(); ?>
        <h3>Nuevo viaje</h3>
        <div class="campo"><label>Camión</label><select name="id_camion" required><?php foreach ($camiones as $c): ?><option value="<?php echo (int) $c['id_camion']; ?>"><?php echo h($c['patente'] . ' · ' . $c['descripcion'] . ' (' . $c['estado'] . ')'); ?></option><?php endforeach; ?></select></div>
        <div class="campo"><label>Repartidor</label><select name="id_usuario" required><?php foreach ($repartidores as $r): ?><option value="<?php echo (int) $r['id_usuario']; ?>"><?php echo h($r['nombre']); ?></option><?php endforeach; ?></select></div>
        <button class="btn btn-primario" type="submit">Crear viaje</button>
    </form>
    <div class="tarjeta"><h3>Viajes abiertos</h3>
        <?php if (!$viajes): ?><p class="suave">No hay viajes abiertos.</p><?php endif; ?>
        <table class="tabla"><tbody><?php foreach ($viajes as $v): ?><tr><td>Viaje <?php echo (int) $v['id_viaje']; ?></td><td><?php echo h($v['patente']); ?></td><td><?php echo h($v['repartidor']); ?></td><td><?php echo badge_estado($v['estado']); ?></td></tr><?php endforeach; ?></tbody></table></div>
</div>
<div class="tarjeta tabla-scroll"><h3>Envíos</h3>
<table class="tabla"><thead><tr><th>Pedido</th><th>Cliente</th><th>Destino</th><th>Estado</th><th>Viaje</th><th></th></tr></thead><tbody>
<?php foreach ($envios as $e): ?>
    <tr><td><a href="<?php echo $act; ?>?action=pedido&id=<?php echo (int) $e['id_venta']; ?>"><?php echo h(folio($e['id_venta'])); ?></a></td><td><?php echo h($e['razon_social']); ?></td><td><?php echo h($e['direccion_entrega']); ?></td><td><?php echo badge_estado($e['estado']); ?></td>
        <td><?php echo $e['id_viaje'] ? 'Viaje ' . (int) $e['id_viaje'] . ' · ' . h($e['patente']) : '—'; ?></td>
        <td><?php if ($e['estado'] === 'Pendiente' && $viajes): ?>
            <form method="post" action="<?php echo $act; ?>?action=asignar_viaje" class="acciones"><?php echo csrf_campo(); ?><input type="hidden" name="id_envio" value="<?php echo (int) $e['id_envio']; ?>">
            <select name="id_viaje"><?php foreach ($viajes as $v): ?><option value="<?php echo (int) $v['id_viaje']; ?>" <?php echo $e['id_viaje'] == $v['id_viaje'] ? 'selected' : ''; ?>>Viaje <?php echo (int) $v['id_viaje']; ?></option><?php endforeach; ?></select>
            <button class="btn btn-chico" type="submit">Asignar</button></form><?php endif; ?></td></tr>
<?php endforeach; ?>
<?php if (!$envios): ?><tr><td colspan="6" class="suave">Sin envíos.</td></tr><?php endif; ?>
</tbody></table></div>
<?php panel_footer(); ?>
