<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_rol([1, 2, 4]);
    require_once __DIR__ . '/../Modelo/modelo.php';
    $categoriaModel = new Categoria_model();
    $categorias = $categoriaModel->getCategoria();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Categorías</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Lista de Categorías</h1>
    <p><a href="../Controlador/controlador.php?action=agregar">+ Agregar Categoría</a></p>

    <table border="1">
        <tr>
            <th>Id Categoría</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($categorias as $categoria) : ?>
        <tr>
            <td><?php echo $categoria['id_categoria']; ?></td>
            <td><?php echo $categoria['nombre']; ?></td>
            <td><?php echo $categoria['descripcion']; ?></td>
            <td>
                <a href="../Controlador/controlador.php?action=editar&id=<?php echo $categoria['id_categoria']; ?>">Editar</a> |
                <a href="../Controlador/controlador.php?action=confirmar_eliminar&id=<?php echo $categoria['id_categoria']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php panel_fin_simple(); ?>
</body>
</html>
