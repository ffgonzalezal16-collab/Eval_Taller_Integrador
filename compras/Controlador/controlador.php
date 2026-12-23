<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]);
require_once __DIR__ . '/../Modelo/modelo.php';

class Compra_controller {
    private $model;

    public function __construct() {
        $this->model = new Compra_model();
    }

    public function cargarCompras() {
        $compras = $this->model->getCompra();
        include __DIR__ . '/../Vista/compra_view.php';
    }

    public function mostrarFormulario() {
        include __DIR__ . '/crear_compra.php';
    }

    public function agregarCompra() {
        $idProveedor = $_POST['id_proveedor'] ?? '';
        $idUsuario   = $_POST['id_usuario'] ?? '';
        $numFactura  = trim($_POST['num_factura'] ?? '');
        $total       = $_POST['total'] ?? '0';

        $resultado = $this->model->insertCompra($idProveedor, $idUsuario, $numFactura, $total);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al agregar: Compra";
        }
    }

    public function mostrarEditarFormulario($id) {
        $compra = $this->model->getCompraById($id);
        include __DIR__ . '/actualizar_compra.php';
    }

    public function editarCompra() {
        $idCompra    = $_POST['id_compra'] ?? '';
        $idProveedor = $_POST['id_proveedor'] ?? '';
        $idUsuario   = $_POST['id_usuario'] ?? '';
        $numFactura  = trim($_POST['num_factura'] ?? '');
        $total       = $_POST['total'] ?? '0';

        $resultado = $this->model->updateCompra($idCompra, $idProveedor, $idUsuario, $numFactura, $total);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al actualizar: Compra";
        }
    }

    public function mostrarEliminarFormulario($id) {
        $compra = $this->model->getCompraById($id);
        include __DIR__ . '/eliminar_compra.php';
    }

    public function eliminarCompra() {
        $idCompra = $_POST['id_compra'] ?? '';
        $resultado = $this->model->deleteCompra($idCompra);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al eliminar: Compra";
        }
    }
}

// Uso del controlador
$compraController = new Compra_controller();

// Acciones según las rutas
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
        case 'listar':
            $compraController->cargarCompras();
            break;
        case 'agregar':
            $compraController->mostrarFormulario();
            break;
        case 'insertar':
            $compraController->agregarCompra();
            break;
        case 'editar':
            $id = $_GET['id'];
            $compraController->mostrarEditarFormulario($id);
            break;
        case 'actualizar':
            $compraController->editarCompra();
            break;
        case 'confirmar_eliminar':
            $id = $_GET['id'];
            $compraController->mostrarEliminarFormulario($id);
            break;
        case 'eliminar':
            $compraController->eliminarCompra();
            break;
    }
} else {
    $compraController->cargarCompras();
}
?>
