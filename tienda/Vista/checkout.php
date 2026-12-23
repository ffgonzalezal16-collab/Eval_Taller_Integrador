<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/_comun.php';
tienda_header('Finalizar compra');
$tieneDir = trim((string) $cliente['direccion']) !== '';
?>
<div class="pasos"><span class="paso hecho">1 · Carrito</span><span class="paso activo">2 · Entrega y pago</span><span class="paso">3 · Pago</span><span class="paso">4 · Confirmación</span></div>
<h1>Finalizar compra</h1>
<form class="checkout-grid" method="post" action="<?php echo h(url_tienda('confirmar')); ?>">
    <?php echo csrf_campo(); ?>
    <div>
        <div class="tarjeta">
            <h3>Cómo recibes tu pedido</h3>
            <label class="opcion"><input type="radio" name="entrega" value="despacho" <?php echo $tieneDir ? 'checked' : 'disabled'; ?>>
                <span><strong>Despacho a domicilio</strong>
                <?php if ($tieneDir): ?>Se envía a: <?php echo h($cliente['direccion']); ?> <span class="pequeno">(puedes cambiarla en tu portal)</span>
                <?php else: ?>Aún no tienes dirección registrada. Agrégala en <a href="<?php echo h(url('portal/Controlador/controlador.php?action=perfil')); ?>">tu portal</a>.<?php endif; ?></span></label>
            <label class="opcion"><input type="radio" name="entrega" value="retiro" <?php echo $tieneDir ? '' : 'checked'; ?>>
                <span><strong>Retiro en bodega</strong>Sin costo. Te avisamos cuando esté listo.</span></label>
        </div>
        <div class="tarjeta">
            <h3>Medio de pago</h3>
            <?php foreach (['Webpay' => 'Tarjeta de débito o crédito', 'Transferencia' => 'Transferencia bancaria', 'PayPal' => 'Cuenta PayPal'] as $m => $d): ?>
            <label class="opcion"><input type="radio" name="metodo" value="<?php echo $m; ?>" <?php echo $m === 'Webpay' ? 'checked' : ''; ?>><span><strong><?php echo $m; ?></strong><?php echo $d; ?></span></label>
            <?php endforeach; ?>
            <p class="pequeno suave">Pago simulado para el proyecto: en el siguiente paso puedes aprobar o rechazar.</p>
        </div>
        <div class="tarjeta">
            <h3>Documento</h3>
            <div class="campo"><select name="tipo_documento"><option>Factura</option><option>Boleta</option></select>
            <small>Factura a nombre de <?php echo h($cliente['razon_social']); ?> (RUT <?php echo h($cliente['rut_identificador']); ?>)</small></div>
        </div>
    </div>
    <aside class="tarjeta">
        <h3>Tu pedido</h3>
        <?php foreach ($c['lineas'] as $l): ?>
            <div class="resumen-linea"><span><?php echo h($l['p']['nombre']); ?> × <?php echo numero($l['cantidad']); ?></span><span><?php echo dinero($l['subtotal']); ?></span></div>
        <?php endforeach; ?>
        <div class="resumen-linea"><span>Neto</span><span><?php echo dinero($c['neto']); ?></span></div>
        <div class="resumen-linea"><span>IVA 19%</span><span><?php echo dinero($c['iva']); ?></span></div>
        <div class="resumen-linea resumen-total"><span>Total</span><span><?php echo dinero($c['total']); ?></span></div>
        <button class="btn btn-primario btn-bloque" type="submit" style="margin-top:16px">Confirmar y pagar</button>
        <p class="pequeno suave">Al confirmar se reserva el stock. Si el pago no se completa puedes cancelar el pedido.</p>
    </aside>
</form>
<?php tienda_footer(); ?>
