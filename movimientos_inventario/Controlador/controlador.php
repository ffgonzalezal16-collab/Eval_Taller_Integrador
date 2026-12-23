<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]);
require_once __DIR__ . '/../Modelo/modelo.php';

class Movimiento_inventario_controller {
    private $model;

    public function __construct() {
        $this->model = new Movimiento_inventario_model();
    }

    public function cargarMovimientosInventario() {
        $movimientosInventario = $this->model->getMovimientoInventario();
        include __DIR__ . '/../Vista/movimiento_inventario_view.php';
    }

    public function mostrarFormulario() {
        include __DIR__ . '/crear_movimiento_inventario.php';
    }

    public function agregarMovimientoInventario() {
        $idProducto   = $_POST['id_producto'] ?? '';
        $idUsuario    = $_POST['id_usuario'] ?? '';
        $tipo         = $_POST['tipo'] ?? '';
        $origen       = $_POST['origen'] ?? '';
        $destino      = $_POST['destino'] ?? '';
        $cantidad     = $_POST['cantidad'] ?? '';
        $motivo       = trim($_POST['motivo'] ?? '');

        $resultado = $this->model->insertMovimientoInventario($idProducto, $idUsuario, $tipo, $origen, $destino, $cantidad, $motivo);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al agregar: Movimiento de Inventario";
        }
    }

    public function mostrarEditarFormulario($id) {
        $movimientoInventario = $this->model->getMovimientoInventarioById($id);
        include __DIR__ . '/actualizar_movimiento_inventario.php';
    }

    public function editarMovimientoInventario() {
        $idMovimiento = $_POST['id_movimiento'] ?? '';
        $idProducto   = $_POST['id_producto'] ?? '';
        $idUsuario    = $_POST['id_usuario'] ?? '';
        $tipo         = $_POST['tipo'] ?? '';
        $origen       = $_POST['origen'] ?? '';
        $destino      = $_POST['destino'] ?? '';
        $cantidad     = $_POST['cantidad'] ?? '';
        $motivo       = trim($_POST['motivo'] ?? '');

        $resultado = $this->model->updateMovimientoInventario($idMovimiento, $idProducto, $idUsuario, $tipo, $origen, $destino, $cantidad, $motivo);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al actualizar: Movimiento de Inventario";
        }
    }

    public function mostrarEliminarFormulario($id) {
        $movimientoInventario = $this->model->getMovimientoInventarioById($id);
        include __DIR__ . '/eliminar_movimiento_inventario.php';
    }

    public function eliminarMovimientoInventario() {
        $idMovimiento = $_POST['id_movimiento'] ?? '';
        $resultado = $this->model->deleteMovimientoInventario($idMovimiento);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al eliminar: Movimiento de Inventario";
        }
    }
}

// Uso del controlador
$movimientoInventarioController = new Movimiento_inventario_controller();

// Acciones según las rutas
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
        case 'listar':
            $movimientoInventarioController->cargarMovimientosInventario();
            break;
        case 'agregar':
            $movimientoInventarioController->mostrarFormulario();
            break;
        case 'insertar':
            $movimientoInventarioController->agregarMovimientoInventario();
            break;
        case 'editar':
            $id = $_GET['id'];
            $movimientoInventarioController->mostrarEditarFormulario($id);
            break;
        case 'actualizar':
            $movimientoInventarioController->editarMovimientoInventario();
            break;
        case 'confirmar_eliminar':
            $id = $_GET['id'];
            $movimientoInventarioController->mostrarEliminarFormulario($id);
            break;
        case 'eliminar':
            $movimientoInventarioController->eliminarMovimientoInventario();
            break;
    }
} else {
    $movimientoInventarioController->cargarMovimientosInventario();
}
?>
