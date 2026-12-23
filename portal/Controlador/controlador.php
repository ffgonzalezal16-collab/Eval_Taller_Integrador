<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/archivos.php';
require_once __DIR__ . '/../../config/pedidos.php';
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../Modelo/modelo.php';

require_rol([ROL_CLIENTE]);
$u = usuario_actual();
$idCliente = $u['id_cliente'];      // siempre sale de la sesión, nunca del formulario
$modelo = new Portal_model();
$pedidos = new Pedido_model();
$action = $_GET['action'] ?? 'perfil';
$irPortal = 'portal/Controlador/controlador.php';

function post_valido() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirigir('portal/Controlador/controlador.php?action=perfil'); }
    csrf_validar();
}

switch ($action) {
    case 'perfil':
        $cliente = $modelo->getCliente($idCliente);
        include __DIR__ . '/../Vista/perfil.php';
        break;

    case 'guardar_perfil':
        post_valido();
        $telefono = trim($_POST['telefono'] ?? '');
        $contacto = trim($_POST['email_contacto'] ?? '');
        $login = trim($_POST['email_login'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        if (!filter_var($login, FILTER_VALIDATE_EMAIL) || ($contacto !== '' && !filter_var($contacto, FILTER_VALIDATE_EMAIL))) {
            flash('error', 'Revisa los correos: no tienen un formato válido.');
            redirigir($irPortal . '?action=perfil');
        }
        if (strlen($telefono) > 30 || strlen($direccion) > 200) {
            flash('error', 'El teléfono o la dirección son demasiado largos.');
            redirigir($irPortal . '?action=perfil');
        }
        try {
            $modelo->actualizarContacto($idCliente, $telefono, $contacto, $direccion);
            $modelo->actualizarEmailLogin($u['id_usuario'], $login);
            $_SESSION['usuario']['email'] = $login;
            flash('ok', 'Tus datos se guardaron.');
        } catch (PDOException $e) {
            flash('error', $e->errorInfo[1] == 1062 ? 'Ese correo de acceso ya está en uso por otra cuenta.' : mensaje_bd($e));
        }
        redirigir($irPortal . '?action=perfil');
        break;

    case 'guardar_logo':
        post_valido();
        try {
            $ruta = guardar_imagen($_FILES['logo'] ?? null, 'logos');
            if ($ruta === null) { flash('aviso', 'No seleccionaste ninguna imagen.'); }
            else {
                $anterior = $modelo->getCliente($idCliente)['logo'];
                $modelo->actualizarLogo($idCliente, $ruta);
                borrar_archivo($anterior);
                flash('ok', 'Logo actualizado.');
            }
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirigir($irPortal . '?action=perfil');
        break;

    case 'cambiar_clave':
        post_valido();
        $actual = $_POST['clave_actual'] ?? '';
        $nueva = $_POST['clave_nueva'] ?? '';
        $conf = $_POST['clave_confirmacion'] ?? '';
        if (!password_verify($actual, (string) $modelo->getHashClave($u['id_usuario']))) {
            flash('error', 'La contraseña actual no es correcta.');
        } elseif (strlen($nueva) < 8) {
            flash('error', 'La contraseña nueva debe tener al menos 8 caracteres.');
        } elseif ($nueva !== $conf) {
            flash('error', 'La confirmación no coincide con la contraseña nueva.');
        } else {
            $modelo->cambiarClave($u['id_usuario'], $nueva);
            flash('ok', 'Tu contraseña fue cambiada.');
        }
        redirigir($irPortal . '?action=perfil');
        break;

    case 'pedidos':
        $lista = $pedidos->ventasDeCliente($idCliente);
        include __DIR__ . '/../Vista/pedidos.php';
        break;

    case 'pedido':
        $venta = $pedidos->venta((int) ($_GET['id'] ?? 0));
        if (!$venta || (int) $venta['id_cliente'] !== $idCliente) { http_response_code(404); exit('Pedido no encontrado.'); }
        $detalle = $pedidos->detalle($venta['id_venta']);
        $envio = $pedidos->envio($venta['id_venta']);
        $seg = $pedidos->seguimiento($venta, $envio);
        include __DIR__ . '/../Vista/pedido.php';
        break;

    default:
        redirigir($irPortal . '?action=perfil');
}
?>
