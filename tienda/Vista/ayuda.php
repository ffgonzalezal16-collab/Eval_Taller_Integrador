<?php
require_once __DIR__ . '/../../includes/layout.php';
tienda_header('Ayuda');
?>
<h1>Ayuda</h1>
<div class="grid-2">
    <div class="tarjeta"><h3>¿Cómo compro?</h3><p>Ingresa con tu cuenta de cliente, agrega productos al carrito, elige despacho o retiro en bodega y paga. Los precios son netos; el IVA (19%) se suma al total.</p></div>
    <div class="tarjeta"><h3>Precio por volumen</h3><p>Algunos productos bajan de precio al superar una cantidad mínima. El carrito aplica el precio automáticamente.</p></div>
    <div class="tarjeta"><h3>Despacho y retiro</h3><p>El despacho se hace a la dirección registrada en tu portal. También puedes retirar sin costo en nuestra bodega.</p></div>
    <div class="tarjeta"><h3>¿No tienes cuenta?</h3><p>Las cuentas de cliente las crea Eval. Escríbenos a contacto@eval.example con el RUT de tu empresa.</p></div>
</div>
<?php tienda_footer(); ?>
