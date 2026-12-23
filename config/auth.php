<?php
// Sesión, login, permisos por rol y utilidades comunes
require_once __DIR__ . '/conexion.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'path' => '/']);
    session_start();
}

// ids de la tabla roles
const ROL_SUPERADMIN = 1;
const ROL_ADMIN      = 2;
const ROL_VENDEDOR   = 3;
const ROL_BODEGUERO  = 4;
const ROL_REPARTIDOR = 5;
const ROL_CAJERO     = 6;
const ROL_CLIENTE    = 7;

function url($ruta = '') {
    return BASE_URL . '/' . ltrim($ruta, '/');
}

function h($texto) {
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// $1.234.567 (pesos chilenos, sin decimales)
function dinero($monto) {
    return '$' . number_format((float) $monto, 0, ',', '.');
}

function numero($n) {
    return number_format((float) $n, 0, ',', '.');
}

function fecha_hora($f) {
    return $f ? date('d-m-Y H:i', strtotime($f)) : '—';
}

function redirigir($ruta) {
    header('Location: ' . (preg_match('#^(https?:)?/#', $ruta) ? $ruta : url($ruta)));
    exit;
}

// Cualquier error de base de datos sin capturar se muestra como mensaje claro (no como error fatal de PHP)
set_exception_handler(function ($e) {
    error_log('[EVAL] ' . get_class($e) . ': ' . $e->getMessage() . ' en ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    $texto = ($e instanceof PDOException) ? mensaje_bd($e) : 'Ocurrió un error inesperado.';
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Error</title>'
       . '<link rel="stylesheet" href="' . h(url('assets/css/eval.css')) . '"></head><body class="pagina-simple">'
       . '<div class="tarjeta-centro"><h1>No se pudo completar</h1><p>' . h($texto) . '</p>'
       . '<p><a class="btn btn-primario" href="javascript:history.back()">Volver</a></p></div></body></html>';
    exit;
});

// ---------- usuario de la sesión ----------
function usuario_actual() {
    return $_SESSION['usuario'] ?? null;
}

function url_inicio_rol($idRol) {
    switch ((int) $idRol) {
        case ROL_CLIENTE:    return 'portal/Controlador/controlador.php?action=perfil';
        case ROL_BODEGUERO:  return 'panel/Controlador/controlador.php?action=inventario';
        case ROL_REPARTIDOR: return 'panel/Controlador/controlador.php?action=repartidor';
        default:             return 'panel/Controlador/controlador.php?action=dashboard';
    }
}

function iniciar_sesion($email, $clave) {
    $st = db()->prepare("SELECT u.*, r.nombre_rol FROM usuarios u INNER JOIN roles r ON r.id_rol = u.id_rol WHERE u.email = :email AND u.estado = 1");
    $st->execute([':email' => trim($email)]);
    $u = $st->fetch();
    if (!$u || !password_verify($clave, $u['password'])) {
        return false;
    }
    // si el algoritmo mejora con el tiempo, la clave se vuelve a guardar
    if (password_needs_rehash($u['password'], PASSWORD_BCRYPT)) {
        $up = db()->prepare("UPDATE usuarios SET password = :p WHERE id_usuario = :id");
        $up->execute([':p' => password_hash($clave, PASSWORD_BCRYPT), ':id' => $u['id_usuario']]);
    }
    session_regenerate_id(true);
    $_SESSION['usuario'] = [
        'id_usuario' => (int) $u['id_usuario'],
        'id_rol'     => (int) $u['id_rol'],
        'rol'        => $u['nombre_rol'],
        'id_cliente' => $u['id_cliente'] !== null ? (int) $u['id_cliente'] : null,
        'nombre'     => trim($u['nombre']),
        'apellido'   => trim($u['apellido']),
        'email'      => $u['email'],
    ];
    return true;
}

function cerrar_sesion() {
    $carrito = null;
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

// ---------- permisos ----------
function require_login() {
    if (!usuario_actual()) {
        $volver = $_SERVER['REQUEST_URI'] ?? '';
        redirigir('login/Controlador/controlador.php?volver=' . urlencode($volver));
    }
}

// $roles = lista de id_rol que pueden entrar. Si no está logueado va al login; si no tiene permiso, 403.
function require_rol(array $roles) {
    require_login();
    $u = usuario_actual();
    if (!in_array($u['id_rol'], $roles, true)) {
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Sin permiso</title>'
           . '<link rel="stylesheet" href="' . h(url('assets/css/eval.css')) . '"></head><body class="pagina-simple">'
           . '<div class="tarjeta-centro"><h1>Sin permiso</h1><p>Tu rol (' . h($u['rol']) . ') no tiene acceso a esta pantalla.</p>'
           . '<p><a class="btn btn-primario" href="' . h(url(url_inicio_rol($u['id_rol']))) . '">Ir a mi inicio</a></p></div></body></html>';
        exit;
    }
}

// ---------- CSRF para formularios nuevos ----------
function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_campo() {
    return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">';
}

function csrf_validar() {
    $enviado = $_POST['csrf'] ?? '';
    if (!is_string($enviado) || !hash_equals($_SESSION['csrf'] ?? '', $enviado)) {
        http_response_code(400);
        exit('Solicitud no válida (token de seguridad incorrecto). Vuelve atrás y recarga la página.');
    }
}

// ---------- mensajes de una sola vez ----------
function flash($tipo = null, $mensaje = null) {
    if ($tipo !== null) {
        $_SESSION['flash'][] = ['tipo' => $tipo, 'mensaje' => $mensaje];
        return;
    }
    $m = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $m;
}

// Mensaje limpio a partir de un error de la base de datos (SIGNAL de procedimientos y triggers)
function mensaje_bd(PDOException $e) {
    $info = $e->errorInfo;
    $codigo = $info[1] ?? 0;
    $texto = $info[2] ?? $e->getMessage();
    if ($codigo == 1644) { return $texto; }                       // reglas de negocio de la base
    if ($codigo == 1062) { return 'Ya existe un registro con ese dato (duplicado).'; }
    if ($codigo == 1451) { return 'No se puede eliminar: el registro está en uso.'; }
    if ($codigo == 1452) { return 'Alguno de los datos relacionados no existe.'; }
    error_log('[EVAL] Error de BD ' . $codigo . ': ' . $texto);   // el detalle técnico queda en el log de Apache, no en pantalla
    return 'No se pudo completar la operación.';
}
?>
