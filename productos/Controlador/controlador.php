<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../config/archivos.php';
require_rol([1, 2, 4]);
require_once __DIR__ . '/../Modelo/modelo.php';

class Producto_controller {
    private $model;

    public function __construct() {
        $this->model = new Producto_model();
    }

    public function cargarProductos() {
        $productos = $this->model->getProducto();
        include __DIR__ . '/../Vista/producto_view.php';
    }

    public function mostrarFormulario() {
        include __DIR__ . '/crear_producto.php';
    }

    public function agregarProducto() {
        $idCategoria             = $_POST['id_categoria'] ?? '';
        $codigoSku               = trim($_POST['codigo_sku'] ?? '');
        $nombre                  = trim($_POST['nombre'] ?? '');
        $descripcion             = trim($_POST['descripcion'] ?? '');
        try {
            $imagen = guardar_imagen($_FILES['imagen'] ?? null, 'productos');
        } catch (RuntimeException $e) {
            echo "Error con la imagen: " . $e->getMessage();
            return;
        }
        $precioCompra            = $_POST['precio_compra'] ?? '0';
        $precioUnitario          = $_POST['precio_unitario'] ?? '0';
        $precioMayorista         = $_POST['precio_mayorista'] ?? '0';
        $cantidadMinimaMayorista = $_POST['cantidad_minima_mayorista'] ?? '1';
        $stockBodega             = $_POST['stock_bodega'] ?? '0';
        $stockLocal              = $_POST['stock_local'] ?? '0';
        $stockMinimo             = $_POST['stock_minimo'] ?? '5';
        $material                = trim($_POST['material'] ?? '');
        $capacidadMl             = $_POST['capacidad_ml'] ?? '';
        $capacidadMl             = ($capacidadMl === '') ? null : $capacidadMl;
        $uso                     = trim($_POST['uso'] ?? '');

        $resultado = $this->model->insertProducto($idCategoria, $codigoSku, $nombre, $descripcion, $imagen, $precioCompra, $precioUnitario, $precioMayorista, $cantidadMinimaMayorista, $stockBodega, $stockLocal, $stockMinimo, $material, $capacidadMl, $uso);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al agregar: Producto";
        }
    }

    public function mostrarEditarFormulario($id) {
        $producto = $this->model->getProductoById($id);
        include __DIR__ . '/actualizar_producto.php';
    }

    public function editarProducto() {
        $idProducto              = $_POST['id_producto'] ?? '';
        $idCategoria             = $_POST['id_categoria'] ?? '';
        $codigoSku               = trim($_POST['codigo_sku'] ?? '');
        $nombre                  = trim($_POST['nombre'] ?? '');
        $descripcion             = trim($_POST['descripcion'] ?? '');
        try {
            $imagen = guardar_imagen($_FILES['imagen'] ?? null, 'productos');
        } catch (RuntimeException $e) {
            echo "Error con la imagen: " . $e->getMessage();
            return;
        }
        $precioCompra            = $_POST['precio_compra'] ?? '0';
        $precioUnitario          = $_POST['precio_unitario'] ?? '0';
        $precioMayorista         = $_POST['precio_mayorista'] ?? '0';
        $cantidadMinimaMayorista = $_POST['cantidad_minima_mayorista'] ?? '1';
        $stockBodega             = $_POST['stock_bodega'] ?? '0';
        $stockLocal              = $_POST['stock_local'] ?? '0';
        $stockMinimo             = $_POST['stock_minimo'] ?? '5';
        $material                = trim($_POST['material'] ?? '');
        $capacidadMl             = $_POST['capacidad_ml'] ?? '';
        $capacidadMl             = ($capacidadMl === '') ? null : $capacidadMl;
        $uso                     = trim($_POST['uso'] ?? '');

        $resultado = $this->model->updateProducto($idProducto, $idCategoria, $codigoSku, $nombre, $descripcion, $imagen, $precioCompra, $precioUnitario, $precioMayorista, $cantidadMinimaMayorista, $stockBodega, $stockLocal, $stockMinimo, $material, $capacidadMl, $uso);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al actualizar: Producto";
        }
    }

    public function mostrarEliminarFormulario($id) {
        $producto = $this->model->getProductoById($id);
        include __DIR__ . '/eliminar_producto.php';
    }

    public function eliminarProducto() {
        $idProducto = $_POST['id_producto'] ?? '';
        $resultado = $this->model->deleteProducto($idProducto);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al eliminar: Producto";
        }
    }
}

// Uso del controlador
$productoController = new Producto_controller();

// Acciones según las rutas
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
        case 'listar':
            $productoController->cargarProductos();
            break;
        case 'agregar':
            $productoController->mostrarFormulario();
            break;
        case 'insertar':
            $productoController->agregarProducto();
            break;
        case 'editar':
            $id = $_GET['id'];
            $productoController->mostrarEditarFormulario($id);
            break;
        case 'actualizar':
            $productoController->editarProducto();
            break;
        case 'confirmar_eliminar':
            $id = $_GET['id'];
            $productoController->mostrarEliminarFormulario($id);
            break;
        case 'eliminar':
            $productoController->eliminarProducto();
            break;
    }
} else {
    $productoController->cargarProductos();
}
?>
