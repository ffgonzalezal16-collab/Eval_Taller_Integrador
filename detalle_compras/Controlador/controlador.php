<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]);
require_once __DIR__ . '/../Modelo/modelo.php';

class Detalle_compra_controller {
    private $model;

    public function __construct() {
        $this->model = new Detalle_compra_model();
    }

    public function cargarDetalleCompras() {
        $detalleCompras = $this->model->getDetalleCompra();
        include __DIR__ . '/../Vista/detalle_compra_view.php';
    }

    public function mostrarFormulario() {
        include __DIR__ . '/crear_detalle_compra.php';
    }

    public function agregarDetalleCompra() {
        $idCompra        = $_POST['id_compra'] ?? '';
        $idProducto      = $_POST['id_producto'] ?? '';
        $cantidad        = $_POST['cantidad'] ?? '';
        $costoUnitario   = $_POST['costo_unitario'] ?? '';
        $subtotal        = $_POST['subtotal'] ?? '';

        $resultado = $this->model->insertDetalleCompra($idCompra, $idProducto, $cantidad, $costoUnitario, $subtotal);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al agregar: Detalle de Compra";
        }
    }

    public function mostrarEditarFormulario($id) {
        $detalleCompra = $this->model->getDetalleCompraById($id);
        include __DIR__ . '/actualizar_detalle_compra.php';
    }

    public function editarDetalleCompra() {
        $idDetalleCompra = $_POST['id_detalle_compra'] ?? '';
        $idCompra        = $_POST['id_compra'] ?? '';
        $idProducto      = $_POST['id_producto'] ?? '';
        $cantidad        = $_POST['cantidad'] ?? '';
        $costoUnitario   = $_POST['costo_unitario'] ?? '';
        $subtotal        = $_POST['subtotal'] ?? '';

        $resultado = $this->model->updateDetalleCompra($idDetalleCompra, $idCompra, $idProducto, $cantidad, $costoUnitario, $subtotal);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al actualizar: Detalle de Compra";
        }
    }

    public function mostrarEliminarFormulario($id) {
        $detalleCompra = $this->model->getDetalleCompraById($id);
        include __DIR__ . '/eliminar_detalle_compra.php';
    }

    public function eliminarDetalleCompra() {
        $idDetalleCompra = $_POST['id_detalle_compra'] ?? '';
        $resultado = $this->model->deleteDetalleCompra($idDetalleCompra);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al eliminar: Detalle de Compra";
        }
    }
}

// Uso del controlador
$detalleCompraController = new Detalle_compra_controller();

// Acciones según las rutas
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
        case 'listar':
            $detalleCompraController->cargarDetalleCompras();
            break;
        case 'agregar':
            $detalleCompraController->mostrarFormulario();
            break;
        case 'insertar':
            $detalleCompraController->agregarDetalleCompra();
            break;
        case 'editar':
            $id = $_GET['id'];
            $detalleCompraController->mostrarEditarFormulario($id);
            break;
        case 'actualizar':
            $detalleCompraController->editarDetalleCompra();
            break;
        case 'confirmar_eliminar':
            $id = $_GET['id'];
            $detalleCompraController->mostrarEliminarFormulario($id);
            break;
        case 'eliminar':
            $detalleCompraController->eliminarDetalleCompra();
            break;
    }
} else {
    $detalleCompraController->cargarDetalleCompras();
}
?>
