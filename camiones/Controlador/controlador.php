<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]);
require_once __DIR__ . '/../Modelo/modelo.php';

class Camion_controller {
    private $model;

    public function __construct() {
        $this->model = new Camion_model();
    }

    public function cargarCamiones() {
        $camiones = $this->model->getCamion();
        include __DIR__ . '/../Vista/camion_view.php';
    }

    public function mostrarFormulario() {
        include __DIR__ . '/crear_camion.php';
    }

    public function agregarCamion() {
        $patente     = trim($_POST['patente'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $estado      = $_POST['estado'] ?? 'Disponible';

        $resultado = $this->model->insertCamion($patente, $descripcion, $estado);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al agregar: Camión";
        }
    }

    public function mostrarEditarFormulario($id) {
        $camion = $this->model->getCamionById($id);
        include __DIR__ . '/actualizar_camion.php';
    }

    public function editarCamion() {
        $idCamion    = $_POST['id_camion'] ?? '';
        $patente     = trim($_POST['patente'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $estado      = $_POST['estado'] ?? 'Disponible';

        $resultado = $this->model->updateCamion($idCamion, $patente, $descripcion, $estado);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al actualizar: Camión";
        }
    }

    public function mostrarEliminarFormulario($id) {
        $camion = $this->model->getCamionById($id);
        include __DIR__ . '/eliminar_camion.php';
    }

    public function eliminarCamion() {
        $idCamion = $_POST['id_camion'] ?? '';
        $resultado = $this->model->deleteCamion($idCamion);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al eliminar: Camión";
        }
    }
}

// Uso del controlador
$camionController = new Camion_controller();

// Acciones según las rutas
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
        case 'listar':
            $camionController->cargarCamiones();
            break;
        case 'agregar':
            $camionController->mostrarFormulario();
            break;
        case 'insertar':
            $camionController->agregarCamion();
            break;
        case 'editar':
            $id = $_GET['id'];
            $camionController->mostrarEditarFormulario($id);
            break;
        case 'actualizar':
            $camionController->editarCamion();
            break;
        case 'confirmar_eliminar':
            $id = $_GET['id'];
            $camionController->mostrarEliminarFormulario($id);
            break;
        case 'eliminar':
            $camionController->eliminarCamion();
            break;
    }
} else {
    $camionController->cargarCamiones();
}
?>
