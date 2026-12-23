<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1]);
require_once __DIR__ . '/../Modelo/modelo.php';

class Rol_controller {
    private $model;

    public function __construct() {
        $this->model = new Rol_model();
    }

    public function cargarRoles() {
        $roles = $this->model->getRol();
        include __DIR__ . '/../Vista/rol_view.php';
    }

    public function mostrarFormulario() {
        include __DIR__ . '/crear_rol.php';
    }

    public function agregarRol() {
        $nombreRol = trim($_POST['nombre_rol'] ?? '');

        $resultado = $this->model->insertRol($nombreRol);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al agregar: Rol";
        }
    }

    public function mostrarEditarFormulario($id) {
        $rol = $this->model->getRolById($id);
        include __DIR__ . '/actualizar_rol.php';
    }

    public function editarRol() {
        $idRol     = $_POST['id_rol'] ?? '';
        $nombreRol = trim($_POST['nombre_rol'] ?? '');

        $resultado = $this->model->updateRol($idRol, $nombreRol);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al actualizar: Rol";
        }
    }

    public function mostrarEliminarFormulario($id) {
        $rol = $this->model->getRolById($id);
        include __DIR__ . '/eliminar_rol.php';
    }

    public function eliminarRol() {
        $idRol = $_POST['id_rol'] ?? '';
        $resultado = $this->model->deleteRol($idRol);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al eliminar: Rol";
        }
    }
}

// Uso del controlador
$rolController = new Rol_controller();

// Acciones según las rutas
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
        case 'listar':
            $rolController->cargarRoles();
            break;
        case 'agregar':
            $rolController->mostrarFormulario();
            break;
        case 'insertar':
            $rolController->agregarRol();
            break;
        case 'editar':
            $id = $_GET['id'];
            $rolController->mostrarEditarFormulario($id);
            break;
        case 'actualizar':
            $rolController->editarRol();
            break;
        case 'confirmar_eliminar':
            $id = $_GET['id'];
            $rolController->mostrarEliminarFormulario($id);
            break;
        case 'eliminar':
            $rolController->eliminarRol();
            break;
    }
} else {
    $rolController->cargarRoles();
}
?>
