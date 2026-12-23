<?php
require_once __DIR__ . '/../../config/auth.php';

// Solo se acepta volver a una ruta de este mismo sitio
function ruta_segura($volver) {
    if (!is_string($volver) || $volver === '') { return null; }
    if ($volver[0] !== '/' || strpos($volver, '//') === 0 || strpos($volver, '\\') !== false) { return null; }
    if (BASE_URL !== '' && strpos($volver, BASE_URL . '/') !== 0) { return null; }
    return $volver;
}

$action = $_GET['action'] ?? 'mostrar';

switch ($action) {
    case 'entrar':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirigir('login/Controlador/controlador.php'); }
        csrf_validar();
        $email = $_POST['email'] ?? '';
        $clave = $_POST['password'] ?? '';
        if ($email !== '' && $clave !== '' && iniciar_sesion($email, $clave)) {
            $u = usuario_actual();
            $destino = ruta_segura($_POST['volver'] ?? '');
            // un cliente no debe terminar en el panel interno ni al revés
            if ($destino && strpos($destino, '/panel/') !== false && $u['id_rol'] === ROL_CLIENTE) { $destino = null; }
            if ($destino && strpos($destino, '/portal/') !== false && $u['id_rol'] !== ROL_CLIENTE) { $destino = null; }
            redirigir($destino ?: url_inicio_rol($u['id_rol']));
        }
        usleep(600000); // pequeña espera para frenar intentos repetidos
        flash('error', 'Datos incorrectos. Revisa tu correo y tu contraseña.');
        $volver = ruta_segura($_POST['volver'] ?? '');
        redirigir('login/Controlador/controlador.php' . ($volver ? '?volver=' . urlencode($volver) : ''));
        break;

    case 'salir':
        cerrar_sesion();
        redirigir('tienda/Controlador/controlador.php?action=catalogo');
        break;

    default:
        if (usuario_actual()) {
            redirigir(url_inicio_rol(usuario_actual()['id_rol']));
        }
        $volver = ruta_segura($_GET['volver'] ?? '');
        include __DIR__ . '/../Vista/login.php';
        break;
}
?>
