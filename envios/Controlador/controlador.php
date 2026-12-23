<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]);
require_once __DIR__ . '/../Modelo/modelo.php';

class Envio_controller {
    private $model;

    public function __construct() {
        $this->model = new Envio_model();
    }

    public function cargarEnvios() {
        $envios = $this->model->getEnvio();
        include __DIR__ . '/../Vista/envio_view.php';
    }

    public function mostrarFormulario() {
        include __DIR__ . '/crear_envio.php';
    }

    public function agregarEnvio() {
        $idVenta         = $_POST['id_venta'] ?? '';
        $idViaje         = $_POST['id_viaje'] ?? '';
        $idViaje         = ($idViaje === '') ? null : $idViaje;

        try {
            $resultado = $this->model->insertEnvio($idVenta, $idViaje);
        } catch (PDOException $e) {
            // el procedimiento avisa si la venta esta anulada, ya tiene envio, etc.
            echo "Error al agregar el envío: " . $e->getMessage();
            echo '<p><a href="controlador.php?action=agregar">Volver</a></p>';
            return;
        }

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al agregar: Envío";
        }
    }

    public function mostrarEditarFormulario($id) {
        $envio = $this->model->getEnvioById($id);
        include __DIR__ . '/actualizar_envio.php';
    }

    public function editarEnvio() {
        $idEnvio          = $_POST['id_envio'] ?? '';
        $idVenta          = $_POST['id_venta'] ?? '';
        $idViaje          = $_POST['id_viaje'] ?? '';
        $idViaje          = ($idViaje === '') ? null : $idViaje;
        $direccionEntrega = trim($_POST['direccion_entrega'] ?? '');
        $estado           = $_POST['estado'] ?? 'Pendiente';
        $fechaEntrega     = $_POST['fecha_entrega'] ?? '';
        $fechaEntrega     = ($fechaEntrega === '') ? null : str_replace('T', ' ', $fechaEntrega);

        $resultado = $this->model->updateEnvio($idEnvio, $idVenta, $idViaje, $direccionEntrega, $estado, $fechaEntrega);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al actualizar: Envío";
        }
    }

    public function mostrarEliminarFormulario($id) {
        $envio = $this->model->getEnvioById($id);
        include __DIR__ . '/eliminar_envio.php';
    }

    public function eliminarEnvio() {
        $idEnvio = $_POST['id_envio'] ?? '';
        $resultado = $this->model->deleteEnvio($idEnvio);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al eliminar: Envío";
        }
    }
}

// Uso del controlador
$envioController = new Envio_controller();

// Acciones según las rutas
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
        case 'listar':
            $envioController->cargarEnvios();
            break;
        case 'agregar':
            $envioController->mostrarFormulario();
            break;
        case 'insertar':
            $envioController->agregarEnvio();
            break;
        case 'editar':
            $id = $_GET['id'];
            $envioController->mostrarEditarFormulario($id);
            break;
        case 'actualizar':
            $envioController->editarEnvio();
            break;
        case 'confirmar_eliminar':
            $id = $_GET['id'];
            $envioController->mostrarEliminarFormulario($id);
            break;
        case 'eliminar':
            $envioController->eliminarEnvio();
            break;
    }
} else {
    $envioController->cargarEnvios();
}
?>
