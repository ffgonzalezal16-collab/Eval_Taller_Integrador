<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]);
require_once __DIR__ . '/../Modelo/modelo.php';

class Viaje_controller {
    private $model;

    public function __construct() {
        $this->model = new Viaje_model();
    }

    public function cargarViajes() {
        $viajes = $this->model->getViaje();
        include __DIR__ . '/../Vista/viaje_view.php';
    }

    public function mostrarFormulario() {
        include __DIR__ . '/crear_viaje.php';
    }

    public function agregarViaje() {
        $idCamion     = $_POST['id_camion'] ?? '';
        $idUsuario    = $_POST['id_usuario'] ?? '';
        $fechaSalida  = str_replace('T', ' ', $_POST['fecha_salida'] ?? '');
        $fechaRegreso = $_POST['fecha_regreso'] ?? '';
        $fechaRegreso = ($fechaRegreso === '') ? null : str_replace('T', ' ', $fechaRegreso);
        $estado       = $_POST['estado'] ?? 'Programado';

        $resultado = $this->model->insertViaje($idCamion, $idUsuario, $fechaSalida, $fechaRegreso, $estado);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al agregar: Viaje";
        }
    }

    public function mostrarEditarFormulario($id) {
        $viaje = $this->model->getViajeById($id);
        include __DIR__ . '/actualizar_viaje.php';
    }

    public function editarViaje() {
        $idViaje      = $_POST['id_viaje'] ?? '';
        $idCamion     = $_POST['id_camion'] ?? '';
        $idUsuario    = $_POST['id_usuario'] ?? '';
        $fechaSalida  = str_replace('T', ' ', $_POST['fecha_salida'] ?? '');
        $fechaRegreso = $_POST['fecha_regreso'] ?? '';
        $fechaRegreso = ($fechaRegreso === '') ? null : str_replace('T', ' ', $fechaRegreso);
        $estado       = $_POST['estado'] ?? 'Programado';

        $resultado = $this->model->updateViaje($idViaje, $idCamion, $idUsuario, $fechaSalida, $fechaRegreso, $estado);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al actualizar: Viaje";
        }
    }

    public function mostrarEliminarFormulario($id) {
        $viaje = $this->model->getViajeById($id);
        include __DIR__ . '/eliminar_viaje.php';
    }

    public function eliminarViaje() {
        $idViaje = $_POST['id_viaje'] ?? '';
        $resultado = $this->model->deleteViaje($idViaje);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al eliminar: Viaje";
        }
    }
}

// Uso del controlador
$viajeController = new Viaje_controller();

// Acciones según las rutas
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
        case 'listar':
            $viajeController->cargarViajes();
            break;
        case 'agregar':
            $viajeController->mostrarFormulario();
            break;
        case 'insertar':
            $viajeController->agregarViaje();
            break;
        case 'editar':
            $id = $_GET['id'];
            $viajeController->mostrarEditarFormulario($id);
            break;
        case 'actualizar':
            $viajeController->editarViaje();
            break;
        case 'confirmar_eliminar':
            $id = $_GET['id'];
            $viajeController->mostrarEliminarFormulario($id);
            break;
        case 'eliminar':
            $viajeController->eliminarViaje();
            break;
    }
} else {
    $viajeController->cargarViajes();
}
?>
