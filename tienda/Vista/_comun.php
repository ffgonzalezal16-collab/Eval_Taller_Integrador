<?php
// Piezas de la tienda reutilizadas en varias vistas
function foto_producto($p, $clase = '') {
    $img = $p['imagen'] ?? '';
    if ($img) { return '<img src="' . h(url_imagen($img)) . '" alt="' . h($p['nombre']) . '">'; }
    return h(strtoupper(substr($p['codigo_sku'] ?? $p['nombre'], 0, 3)));
}
function url_tienda($accion, $extra = '') {
    return url('tienda/Controlador/controlador.php?action=' . $accion . $extra);
}
