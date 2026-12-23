<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]);
require_once __DIR__ . '/../Modelo/modelo.php';

class Proveedor_controller {
    private $model;

    public function __construct() {
        $this->model = new Proveedor_model();
    }

    public function cargarProveedores() {
        $proveedores = $this->model->getProveedor();
        include __DIR__ . '/../Vista/proveedor_view.php';
    }

    public function mostrarFormulario() {
        include __DIR__ . '/crear_proveedor.php';
    }

    public function agregarProveedor() {
        $rutIdentificador = trim($_POST['rut_identificador'] ?? '');
        $razonSocial      = trim($_POST['razon_social'] ?? '');
        $telefono         = trim($_POST['telefono'] ?? '');
        $email            = trim($_POST['email'] ?? '');
        $direccion        = trim($_POST['direccion'] ?? '');

        $resultado = $this->model->insertProveedor($rutIdentificador, $razonSocial, $telefono, $email, $direccion);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al agregar: Proveedor";
        }
    }

    public function mostrarEditarFormulario($id) {
        $proveedor = $this->model->getProveedorById($id);
        include __DIR__ . '/actualizar_proveedor.php';
    }

    public function editarProveedor() {
        $idProveedor      = $_POST['id_proveedor'] ?? '';
        $rutIdentificador = trim($_POST['rut_identificador'] ?? '');
        $razonSocial      = trim($_POST['razon_social'] ?? '');
        $telefono         = trim($_POST['telefono'] ?? '');
        $email            = trim($_POST['email'] ?? '');
        $direccion        = trim($_POST['direccion'] ?? '');

        $resultado = $this->model->updateProveedor($idProveedor, $rutIdentificador, $razonSocial, $telefono, $email, $direccion);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al actualizar: Proveedor";
        }
    }

    public function mostrarEliminarFormulario($id) {
        $proveedor = $this->model->getProveedorById($id);
        include __DIR__ . '/eliminar_proveedor.php';
    }

    public function eliminarProveedor() {
        $idProveedor = $_POST['id_proveedor'] ?? '';
        $resultado = $this->model->deleteProveedor($idProveedor);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al eliminar: Proveedor";
        }
    }
}

// Uso del controlador
$proveedorController = new Proveedor_controller();

// Acciones según las rutas
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
        case 'listar':
            $proveedorController->cargarProveedores();
            break;
        case 'agregar':
            $proveedorController->mostrarFormulario();
            break;
        case 'insertar':
            $proveedorController->agregarProveedor();
            break;
        case 'editar':
            $id = $_GET['id'];
            $proveedorController->mostrarEditarFormulario($id);
            break;
        case 'actualizar':
            $proveedorController->editarProveedor();
            break;
        case 'confirmar_eliminar':
            $id = $_GET['id'];
            $proveedorController->mostrarEliminarFormulario($id);
            break;
        case 'eliminar':
            $proveedorController->eliminarProveedor();
            break;
    }
} else {
    $proveedorController->cargarProveedores();
}
?>
