<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]);
require_once __DIR__ . '/../Modelo/modelo.php';

class cliente_controller {
    private $model;

    public function __construct() {
        $this->model = new cliente_model();
    }

    public function cargarclientes() {
        $clientes = $this->model->getcliente();
        include __DIR__ . '/../Vista/cliente_view.php';
    }

    public function mostrarFormulario() {
        include __DIR__ . '/crear_clientes.php';
    }

    public function agregarcliente() {
        $rut             = $_POST['rut_identificador'] ?? '';
        $razon           = trim($_POST['razon_social'] ?? '');
        $giro            = trim($_POST['giro'] ?? '');
        $telefono        = $_POST['telefono'] ?? '';
        $email           = $_POST['email'] ?? '';
        $direccion       = $_POST['direccion'] ?? '';

        $resultado = $this->model->insertcliente($rut, $razon, $giro, $telefono, $email, $direccion);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al agregar el cliente";
        }
    }

    public function mostrarEditarFormulario($id) {
        $cliente = $this->model->getclienteById($id);
        include __DIR__ . '/actualizar_clientes.php';
    }

    public function editarcliente() {
        $id              = $_POST['id_cliente'] ?? '';
        $rut             = $_POST['rut_identificador'] ?? '';
        $razon           = trim($_POST['razon_social'] ?? '');
        $giro            = trim($_POST['giro'] ?? '');
        $telefono        = $_POST['telefono'] ?? '';
        $email           = $_POST['email'] ?? '';
        $direccion       = $_POST['direccion'] ?? '';


        $resultado = $this->model->updatecliente($id, $rut, $razon, $giro, $telefono, $email, $direccion);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al actualizar el cliente";
        }
    }

    public function mostrarEliminarFormulario($id) {
        $cliente = $this->model->getclienteById($id);
        include __DIR__ . '/eliminar_clientes.php';
    }

    public function eliminarcliente() {
        $idcliente = $_POST['id_cliente'] ?? '';
        $resultado = $this->model->deletecliente($idcliente);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al eliminar el cliente";
        }
    }
}

// Uso del controlador
$clienteController = new cliente_controller();

// Acciones según las rutas
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
        case 'listar':
            $clienteController->cargarclientes();
            break;
        case 'agregar':
            $clienteController->mostrarFormulario();
            break;
        case 'insertar':
            $clienteController->agregarcliente();
            break;
        case 'editar':
            $id = $_GET['id'];
            $clienteController->mostrarEditarFormulario($id);
            break;
        case 'actualizar':
            $clienteController->editarcliente();
            break;
        case 'confirmar_eliminar':
            $id = $_GET['id'];
            $clienteController->mostrarEliminarFormulario($id);
            break;
        case 'eliminar':
            $clienteController->eliminarcliente();
            break;
    }
} else {
    $clienteController->cargarclientes();
}
?>