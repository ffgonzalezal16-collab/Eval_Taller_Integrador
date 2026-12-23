<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1]);
require_once __DIR__ . '/../Modelo/modelo.php';

class Usuario_controller {
    private $model;

    public function __construct() {
        $this->model = new Usuario_model();
    }

    public function cargarUsuarios() {
        $usuarios = $this->model->getUsuario();
        include __DIR__ . '/../Vista/usuario_view.php';
    }

    public function mostrarFormulario() {
        include __DIR__ . '/crear_usuario.php';
    }

    public function agregarUsuario() {
        $idRol           = $_POST['id_rol'] ?? '';
        $nombre          = trim($_POST['nombre'] ?? '');
        $apellido        = trim($_POST['apellido'] ?? '');
        $genero          = $_POST['genero'] ?? '';
        $fechaNacimiento = $_POST['fecha_nacimiento'] ?? '';
        $email           = trim($_POST['email'] ?? '');
        $telefono        = trim($_POST['telefono'] ?? '');
        $password        = password_hash($_POST['password'] ?? '', PASSWORD_BCRYPT); // la clave se guarda hasheada
        $estado          = $_POST['estado'] ?? 1;
        $idCliente       = $_POST['id_cliente'] ?? '';
        $idCliente       = ($idCliente === '') ? null : $idCliente;

        try {
            $resultado = $this->model->insertusuario($idRol, $nombre, $apellido, $genero, $fechaNacimiento, $email, $telefono, $password, $estado, $idCliente);
        } catch (PDOException $e) {
            // por ejemplo: rol Cliente sin id_cliente, email repetido, cliente que ya tiene usuario
            echo "Error al agregar el Usuario: " . $e->getMessage();
            echo '<p><a href="controlador.php?action=agregar">Volver</a></p>';
            return;
        }

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al agregar el Usuario";
        }
    }

    public function mostrarEditarFormulario($id) {
        $usuario = $this->model->getUsuarioById($id);
        include __DIR__ . '/actualizar_usuario.php';
    }

    public function editarUsuario() {
        $idUsuario       = $_POST['id_usuario'] ?? '';
        $idRol           = $_POST['id_rol'] ?? '';
        $nombre          = trim($_POST['nombre'] ?? '');
        $apellido        = trim($_POST['apellido'] ?? '');
        $genero          = $_POST['genero'] ?? '';
        $fechaNacimiento = $_POST['fecha_nacimiento'] ?? '';
        $email           = trim($_POST['email'] ?? '');
        $telefono        = trim($_POST['telefono'] ?? '');
        $password        = $_POST['password'] ?? '';
        if ($password === '') {
            // sin clave nueva: se conserva la actual
            $actual   = $this->model->getUsuarioById($idUsuario);
            $password = $actual['password'];
        } else {
            $password = password_hash($password, PASSWORD_BCRYPT);
        }
        $estado          = $_POST['estado'] ?? 1;
        $idCliente       = $_POST['id_cliente'] ?? '';
        $idCliente       = ($idCliente === '') ? null : $idCliente;

        try {
            $resultado = $this->model->updateUsuario($idUsuario, $idRol, $nombre, $apellido, $genero, $fechaNacimiento, $email, $telefono, $password, $estado, $idCliente);
        } catch (PDOException $e) {
            echo "Error al actualizar el Usuario: " . $e->getMessage();
            echo '<p><a href="controlador.php?action=listar">Volver</a></p>';
            return;
        }

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al actualizar el Usuario";
        }
    }

    public function mostrarEliminarFormulario($id) {
        $usuario = $this->model->getUsuarioById($id);
        include __DIR__ . '/eliminar_usuario.php';
    }

    public function eliminarUsuario() {
        $idUsuario = $_POST['id_usuario'] ?? '';
        $resultado = $this->model->deleteUsuario($idUsuario);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al eliminar el Usuario";
        }
    }
}

// Uso del controlador
$usuarioController = new Usuario_controller();

// Acciones según las rutas
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
        case 'listar':
            $usuarioController->cargarUsuarios();
            break;
        case 'agregar':
            $usuarioController->mostrarFormulario();
            break;
        case 'insertar':
            $usuarioController->agregarUsuario();
            break;
        case 'editar':
            $id = $_GET['id'];
            $usuarioController->mostrarEditarFormulario($id);
            break;
        case 'actualizar':
            $usuarioController->editarUsuario();
            break;
        case 'confirmar_eliminar':
            $id = $_GET['id'];
            $usuarioController->mostrarEliminarFormulario($id);
            break;
        case 'eliminar':
            $usuarioController->eliminarUsuario();
            break;
    }
} else {
    $usuarioController->cargarUsuarios();
}
?>