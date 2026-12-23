<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2]);
require_once __DIR__ . '/../Modelo/modelo.php';

class Venta_controller {
    private $model;

    public function __construct() {
        $this->model = new Venta_model();
    }

    public function cargarVentas() {
        $ventas = $this->model->getVenta();
        include __DIR__ . '/../Vista/venta_view.php';
    }

    public function mostrarFormulario() {
        include __DIR__ . '/crear_venta.php';
    }

    public function agregarVenta() {
        $idCliente     = $_POST['id_cliente'] ?? '';
        $idUsuario     = $_POST['id_usuario'] ?? '';
        $tipoDocumento = $_POST['tipo_documento'] ?? 'Factura';
        $estadoPago    = $_POST['estado_pago'] ?? 'Pagado';
        $estadoPedido  = $_POST['estado_pedido'] ?? 'Pendiente';
        $total         = $_POST['total'] ?? '0';

        $resultado = $this->model->insertVenta($idCliente, $idUsuario, $tipoDocumento, $estadoPago, $estadoPedido, $total);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al agregar: Venta";
        }
    }

    public function mostrarEditarFormulario($id) {
        $venta = $this->model->getVentaById($id);
        include __DIR__ . '/actualizar_venta.php';
    }

    public function editarVenta() {
        $idVenta       = $_POST['id_venta'] ?? '';
        $idCliente     = $_POST['id_cliente'] ?? '';
        $idUsuario     = $_POST['id_usuario'] ?? '';
        $tipoDocumento = $_POST['tipo_documento'] ?? 'Factura';
        $estadoPago    = $_POST['estado_pago'] ?? 'Pagado';
        $estadoPedido  = $_POST['estado_pedido'] ?? 'Pendiente';
        $total         = $_POST['total'] ?? '0';

        $resultado = $this->model->updateVenta($idVenta, $idCliente, $idUsuario, $tipoDocumento, $estadoPago, $estadoPedido, $total);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al actualizar: Venta";
        }
    }

    public function mostrarEliminarFormulario($id) {
        $venta = $this->model->getVentaById($id);
        include __DIR__ . '/eliminar_venta.php';
    }

    public function eliminarVenta() {
        $idVenta = $_POST['id_venta'] ?? '';
        $resultado = $this->model->deleteVenta($idVenta);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al eliminar: Venta";
        }
    }
}

// Uso del controlador
$ventaController = new Venta_controller();

// Acciones según las rutas
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
        case 'listar':
            $ventaController->cargarVentas();
            break;
        case 'agregar':
            $ventaController->mostrarFormulario();
            break;
        case 'insertar':
            $ventaController->agregarVenta();
            break;
        case 'editar':
            $id = $_GET['id'];
            $ventaController->mostrarEditarFormulario($id);
            break;
        case 'actualizar':
            $ventaController->editarVenta();
            break;
        case 'confirmar_eliminar':
            $id = $_GET['id'];
            $ventaController->mostrarEliminarFormulario($id);
            break;
        case 'eliminar':
            $ventaController->eliminarVenta();
            break;
    }
} else {
    $ventaController->cargarVentas();
}
?>
