<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../config/archivos.php';
require_rol([1, 2, 4]); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Actualizar Producto</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Actualizar Producto</h1>
    <form action="controlador.php?action=actualizar" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">

        <label for="id_categoria">ID Categoría:</label>
        <input type="number" id="id_categoria" name="id_categoria" value="<?php echo $producto['id_categoria']; ?>" required><br>

        <label for="codigo_sku">Código SKU:</label>
        <input type="text" id="codigo_sku" name="codigo_sku" value="<?php echo $producto['codigo_sku']; ?>" required><br>

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="<?php echo $producto['nombre']; ?>" required><br>

        <label for="descripcion">Descripción:</label>
        <input type="text" id="descripcion" name="descripcion" value="<?php echo $producto['descripcion']; ?>"><br>

        <label for="imagen">Imagen:</label>
        <?php if ($producto['imagen']) { ?><img class="mini" src="<?php echo h(url($producto['imagen'])); ?>" alt=""><br><?php } ?><input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp"><br>

        <label for="precio_compra">Precio Compra:</label>
        <input type="number" step="0.01" id="precio_compra" name="precio_compra" value="<?php echo $producto['precio_compra']; ?>" required><br>

        <label for="precio_unitario">Precio Unitario (neto):</label>
        <input type="number" step="0.01" id="precio_unitario" name="precio_unitario" value="<?php echo $producto['precio_unitario']; ?>" required><br>

        <label for="precio_mayorista">Precio Mayorista (neto):</label>
        <input type="number" step="0.01" id="precio_mayorista" name="precio_mayorista" value="<?php echo $producto['precio_mayorista']; ?>" required><br>

        <label for="cantidad_minima_mayorista">Cantidad mínima mayorista:</label>
        <input type="number" id="cantidad_minima_mayorista" name="cantidad_minima_mayorista" value="<?php echo $producto['cantidad_minima_mayorista']; ?>" required><br>

        <label for="stock_bodega">Stock Bodega:</label>
        <input type="number" id="stock_bodega" name="stock_bodega" value="<?php echo $producto['stock_bodega']; ?>" required><br>

        <label for="stock_local">Stock Local:</label>
        <input type="number" id="stock_local" name="stock_local" value="<?php echo $producto['stock_local']; ?>" required><br>

        <label for="stock_minimo">Stock Mínimo:</label>
        <input type="number" id="stock_minimo" name="stock_minimo" value="<?php echo $producto['stock_minimo']; ?>" required><br>

        <label for="material">Material:</label>
        <input type="text" id="material" name="material" value="<?php echo $producto['material']; ?>"><br>

        <label for="capacidad_ml">Capacidad (ml):</label>
        <input type="number" id="capacidad_ml" name="capacidad_ml" value="<?php echo $producto['capacidad_ml']; ?>"><br>

        <label for="uso">Uso:</label>
        <input type="text" id="uso" name="uso" value="<?php echo $producto['uso']; ?>"><br>

        <input type="submit" value="Actualizar">
        <a href="controlador.php?action=listar">Cancelar</a>
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
