<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../config/archivos.php';
require_rol([1, 2, 4]);
    require_once __DIR__ . '/../Modelo/modelo.php';
    $productoModel = new Producto_model();
    $productos = $productoModel->getProducto();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Productos</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Lista de Productos</h1>
    <p><a href="../Controlador/controlador.php?action=agregar">+ Agregar Producto</a></p>

    <table border="1">
        <tr>
            <th>Id Producto</th>
            <th>ID Categoría</th>
            <th>Código SKU</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Imagen</th>
            <th>Precio Compra</th>
            <th>Precio Unitario (neto)</th>
            <th>Precio Mayorista (neto)</th>
            <th>Cantidad mínima mayorista</th>
            <th>Stock Bodega</th>
            <th>Stock Local</th>
            <th>Stock Mínimo</th>
            <th>Material</th>
            <th>Capacidad (ml)</th>
            <th>Uso</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($productos as $producto) : ?>
        <tr>
            <td><?php echo $producto['id_producto']; ?></td>
            <td><?php echo $producto['id_categoria']; ?></td>
            <td><?php echo $producto['codigo_sku']; ?></td>
            <td><?php echo $producto['nombre']; ?></td>
            <td><?php echo $producto['descripcion']; ?></td>
            <td><?php if ($producto['imagen']) { ?><img class="mini" src="<?php echo h(url($producto['imagen'])); ?>" alt=""><?php } ?></td>
            <td><?php echo $producto['precio_compra']; ?></td>
            <td><?php echo $producto['precio_unitario']; ?></td>
            <td><?php echo $producto['precio_mayorista']; ?></td>
            <td><?php echo $producto['cantidad_minima_mayorista']; ?></td>
            <td><?php echo $producto['stock_bodega']; ?></td>
            <td><?php echo $producto['stock_local']; ?></td>
            <td><?php echo $producto['stock_minimo']; ?></td>
            <td><?php echo $producto['material']; ?></td>
            <td><?php echo $producto['capacidad_ml']; ?></td>
            <td><?php echo $producto['uso']; ?></td>
            <td>
                <a href="../Controlador/controlador.php?action=editar&id=<?php echo $producto['id_producto']; ?>">Editar</a> |
                <a href="../Controlador/controlador.php?action=confirmar_eliminar&id=<?php echo $producto['id_producto']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php panel_fin_simple(); ?>
</body>
</html>
