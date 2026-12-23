<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]);
require_once __DIR__ . '/../Modelo/modelo.php';

class Alerta_stock_controller {
    private $model;

    public function __construct() {
        $this->model = new Alerta_stock_model();
    }

    public function cargarAlertasStock() {
        $alertasStock = $this->model->getAlertaStock();
        include __DIR__ . '/../Vista/alerta_stock_view.php';
    }

    public function mostrarFormulario() {
        include __DIR__ . '/crear_alerta_stock.php';
    }

    public function agregarAlertaStock() {
        $idProducto  = $_POST['id_producto'] ?? '';
        $ubicacion   = $_POST['ubicacion'] ?? '';
        $stockActual = $_POST['stock_actual'] ?? '';
        $mensaje     = trim($_POST['mensaje'] ?? '');
        $leida       = $_POST['leida'] ?? '0';

        $resultado = $this->model->insertAlertaStock($idProducto, $ubicacion, $stockActual, $mensaje, $leida);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al agregar: Alerta de Stock";
        }
    }

    public function mostrarEditarFormulario($id) {
        $alertaStock = $this->model->getAlertaStockById($id);
        include __DIR__ . '/actualizar_alerta_stock.php';
    }

    public function editarAlertaStock() {
        $idAlerta    = $_POST['id_alerta'] ?? '';
        $idProducto  = $_POST['id_producto'] ?? '';
        $ubicacion   = $_POST['ubicacion'] ?? '';
        $stockActual = $_POST['stock_actual'] ?? '';
        $mensaje     = trim($_POST['mensaje'] ?? '');
        $leida       = $_POST['leida'] ?? '0';

        $resultado = $this->model->updateAlertaStock($idAlerta, $idProducto, $ubicacion, $stockActual, $mensaje, $leida);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al actualizar: Alerta de Stock";
        }
    }

    public function mostrarEliminarFormulario($id) {
        $alertaStock = $this->model->getAlertaStockById($id);
        include __DIR__ . '/eliminar_alerta_stock.php';
    }

    public function eliminarAlertaStock() {
        $idAlerta = $_POST['id_alerta'] ?? '';
        $resultado = $this->model->deleteAlertaStock($idAlerta);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al eliminar: Alerta de Stock";
        }
    }
}

// Uso del controlador
$alertaStockController = new Alerta_stock_controller();

// Acciones según las rutas
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
        case 'listar':
            $alertaStockController->cargarAlertasStock();
            break;
        case 'agregar':
            $alertaStockController->mostrarFormulario();
            break;
        case 'insertar':
            $alertaStockController->agregarAlertaStock();
            break;
        case 'editar':
            $id = $_GET['id'];
            $alertaStockController->mostrarEditarFormulario($id);
            break;
        case 'actualizar':
            $alertaStockController->editarAlertaStock();
            break;
        case 'confirmar_eliminar':
            $id = $_GET['id'];
            $alertaStockController->mostrarEliminarFormulario($id);
            break;
        case 'eliminar':
            $alertaStockController->eliminarAlertaStock();
            break;
    }
} else {
    $alertaStockController->cargarAlertasStock();
}
?>
