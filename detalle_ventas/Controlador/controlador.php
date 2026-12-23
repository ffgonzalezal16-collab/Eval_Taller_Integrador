<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]);
require_once __DIR__ . '/../Modelo/modelo.php';

class Detalle_venta_controller {
    private $model;

    public function __construct() {
        $this->model = new Detalle_venta_model();
    }

    public function cargarDetalleVentas() {
        $detalleVentas = $this->model->getDetalleVenta();
        include __DIR__ . '/../Vista/detalle_venta_view.php';
    }

    public function mostrarFormulario() {
        include __DIR__ . '/crear_detalle_venta.php';
    }

    public function agregarDetalleVenta() {
        $idVenta        = $_POST['id_venta'] ?? '';
        $idProducto     = $_POST['id_producto'] ?? '';
        $cantidad       = $_POST['cantidad'] ?? '';
        $precioUnitario = $_POST['precio_unitario'] ?? '';
        $subtotal       = $_POST['subtotal'] ?? '';

        $resultado = $this->model->insertDetalleVenta($idVenta, $idProducto, $cantidad, $precioUnitario, $subtotal);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al agregar: Detalle de Venta";
        }
    }

    public function mostrarEditarFormulario($id) {
        $detalleVenta = $this->model->getDetalleVentaById($id);
        include __DIR__ . '/actualizar_detalle_venta.php';
    }

    public function editarDetalleVenta() {
        $idDetalleVenta = $_POST['id_detalle_venta'] ?? '';
        $idVenta        = $_POST['id_venta'] ?? '';
        $idProducto     = $_POST['id_producto'] ?? '';
        $cantidad       = $_POST['cantidad'] ?? '';
        $precioUnitario = $_POST['precio_unitario'] ?? '';
        $subtotal       = $_POST['subtotal'] ?? '';

        $resultado = $this->model->updateDetalleVenta($idDetalleVenta, $idVenta, $idProducto, $cantidad, $precioUnitario, $subtotal);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al actualizar: Detalle de Venta";
        }
    }

    public function mostrarEliminarFormulario($id) {
        $detalleVenta = $this->model->getDetalleVentaById($id);
        include __DIR__ . '/eliminar_detalle_venta.php';
    }

    public function eliminarDetalleVenta() {
        $idDetalleVenta = $_POST['id_detalle_venta'] ?? '';
        $resultado = $this->model->deleteDetalleVenta($idDetalleVenta);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al eliminar: Detalle de Venta";
        }
    }
}

// Uso del controlador
$detalleVentaController = new Detalle_venta_controller();

// Acciones según las rutas
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
        case 'listar':
            $detalleVentaController->cargarDetalleVentas();
            break;
        case 'agregar':
            $detalleVentaController->mostrarFormulario();
            break;
        case 'insertar':
            $detalleVentaController->agregarDetalleVenta();
            break;
        case 'editar':
            $id = $_GET['id'];
            $detalleVentaController->mostrarEditarFormulario($id);
            break;
        case 'actualizar':
            $detalleVentaController->editarDetalleVenta();
            break;
        case 'confirmar_eliminar':
            $id = $_GET['id'];
            $detalleVentaController->mostrarEliminarFormulario($id);
            break;
        case 'eliminar':
            $detalleVentaController->eliminarDetalleVenta();
            break;
    }
} else {
    $detalleVentaController->cargarDetalleVentas();
}
?>
