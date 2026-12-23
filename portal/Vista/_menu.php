<?php
function portal_menu($activo) {
    $b = url('portal/Controlador/controlador.php?action=');
    echo '<div class="pasos">';
    foreach (['perfil' => 'Mis datos', 'pedidos' => 'Mis pedidos'] as $k => $t) {
        echo '<a class="paso ' . ($k === $activo ? 'activo' : '') . '" href="' . h($b . $k) . '">' . h($t) . '</a>';
    }
    echo '<a class="paso" href="' . h(url('tienda/Controlador/controlador.php?action=catalogo')) . '">Ir a la tienda</a></div>';
}
