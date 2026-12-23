<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/archivos.php';
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../Modelo/modelo.php';

// Mi perfil: lo usan todos los usuarios internos (los clientes tienen su propio portal)
require_login();
$u = usuario_actual();
if ($u['id_rol'] === ROL_CLIENTE) { redirigir('portal/Controlador/controlador.php?action=perfil'); }

$modelo = new Perfil_model();
$action = $_GET['action'] ?? 'ver';
$irPerfil = 'perfil/Controlador/controlador.php';

function post_perfil() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirigir('perfil/Controlador/controlador.php'); }
    csrf_validar();
}

switch ($action) {
    case 'guardar':
        post_perfil();
        $nombre = trim($_POST['nombre'] ?? '');
        $apellido = trim($_POST['apellido'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $email = trim($_POST['email'] ?? '');
        if ($nombre === '' || $apellido === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Completa nombre y apellido, y revisa que el correo sea válido.');
        } elseif (strlen($nombre) > 100 || strlen($apellido) > 100 || strlen($telefono) > 100) {
            flash('error', 'Alguno de los datos es demasiado largo.');
        } else {
            try {
                $modelo->actualizarDatos($u['id_usuario'], $nombre, $apellido, $telefono, $email);
                $_SESSION['usuario']['nombre'] = $nombre;
                $_SESSION['usuario']['apellido'] = $apellido;
                $_SESSION['usuario']['email'] = $email;
                flash('ok', 'Tus datos se guardaron.');
            } catch (PDOException $e) {
                flash('error', $e->errorInfo[1] == 1062 ? 'Ese correo ya lo usa otra cuenta.' : mensaje_bd($e));
            }
        }
        redirigir($irPerfil);
        break;

    case 'foto':
        post_perfil();
        try {
            $ruta = guardar_imagen($_FILES['foto'] ?? null, 'usuarios');
            if ($ruta === null) { flash('aviso', 'No seleccionaste ninguna imagen.'); }
            else {
                $anterior = $modelo->getUsuario($u['id_usuario'])['foto'];
                $modelo->actualizarFoto($u['id_usuario'], $ruta);
                borrar_archivo($anterior);
                flash('ok', 'Foto actualizada.');
            }
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirigir($irPerfil);
        break;

    case 'clave':
        post_perfil();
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
        redirigir($irPerfil);
        break;

    default:
        $usuario = $modelo->getUsuario($u['id_usuario']);
        include __DIR__ . '/../Vista/perfil.php';
}
?>
