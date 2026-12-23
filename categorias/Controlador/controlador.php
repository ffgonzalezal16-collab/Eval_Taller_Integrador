<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]);
require_once __DIR__ . '/../Modelo/modelo.php';

class Categoria_controller {
    private $model;

    public function __construct() {
        $this->model = new Categoria_model();
    }

    public function cargarCategorias() {
        $categorias = $this->model->getCategoria();
        include __DIR__ . '/../Vista/categoria_view.php';
    }

    public function mostrarFormulario() {
        include __DIR__ . '/crear_categoria.php';
    }

    public function agregarCategoria() {
        $nombre      = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');

        $resultado = $this->model->insertCategoria($nombre, $descripcion);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al agregar: Categoría";
        }
    }

    public function mostrarEditarFormulario($id) {
        $categoria = $this->model->getCategoriaById($id);
        include __DIR__ . '/actualizar_categoria.php';
    }

    public function editarCategoria() {
        $idCategoria = $_POST['id_categoria'] ?? '';
        $nombre      = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');

        $resultado = $this->model->updateCategoria($idCategoria, $nombre, $descripcion);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al actualizar: Categoría";
        }
    }

    public function mostrarEliminarFormulario($id) {
        $categoria = $this->model->getCategoriaById($id);
        include __DIR__ . '/eliminar_categoria.php';
    }

    public function eliminarCategoria() {
        $idCategoria = $_POST['id_categoria'] ?? '';
        $resultado = $this->model->deleteCategoria($idCategoria);

        if ($resultado) {
            header("Location: controlador.php?action=listar");
            exit;
        } else {
            echo "Error al eliminar: Categoría";
        }
    }
}

// Uso del controlador
$categoriaController = new Categoria_controller();

// Acciones según las rutas
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
        case 'listar':
            $categoriaController->cargarCategorias();
            break;
        case 'agregar':
            $categoriaController->mostrarFormulario();
            break;
        case 'insertar':
            $categoriaController->agregarCategoria();
            break;
        case 'editar':
            $id = $_GET['id'];
            $categoriaController->mostrarEditarFormulario($id);
            break;
        case 'actualizar':
            $categoriaController->editarCategoria();
            break;
        case 'confirmar_eliminar':
            $id = $_GET['id'];
            $categoriaController->mostrarEliminarFormulario($id);
            break;
        case 'eliminar':
            $categoriaController->eliminarCategoria();
            break;
    }
} else {
    $categoriaController->cargarCategorias();
}
?>
