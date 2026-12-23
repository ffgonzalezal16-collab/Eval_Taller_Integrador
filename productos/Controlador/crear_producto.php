<?php require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../config/archivos.php';
require_rol([1, 2, 4]); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto</title>
    <?php enlace_css(); ?>
</head>
<body class="panel-body">
<?php panel_inicio_simple(); ?>
    <h1>Agregar Producto</h1>
    <form action="controlador.php?action=insertar" method="POST" enctype="multipart/form-data">

        <p>
            <label for="id_categoria">ID Categoría:</label><br/>
            <input type="number" id="id_categoria" name="id_categoria" required>
        </p>

        <p>
            <label for="codigo_sku">Código SKU:</label><br/>
            <input type="text" id="codigo_sku" name="codigo_sku" required>
        </p>

        <p>
            <label for="nombre">Nombre:</label><br/>
            <input type="text" id="nombre" name="nombre" required>
        </p>

        <p>
            <label for="descripcion">Descripción:</label><br/>
            <input type="text" id="descripcion" name="descripcion">
        </p>

        <p>
            <label for="imagen">Imagen:</label><br/>
            <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp">
        </p>

        <p>
            <label for="precio_compra">Precio Compra:</label><br/>
            <input type="number" step="0.01" id="precio_compra" name="precio_compra" value="0" required>
        </p>

        <p>
            <label for="precio_unitario">Precio Unitario (neto):</label><br/>
            <input type="number" step="0.01" id="precio_unitario" name="precio_unitario" value="0" required>
        </p>

        <p>
            <label for="precio_mayorista">Precio Mayorista (neto):</label><br/>
            <input type="number" step="0.01" id="precio_mayorista" name="precio_mayorista" value="0" required>
        </p>

        <p>
            <label for="cantidad_minima_mayorista">Cantidad mínima mayorista:</label><br/>
            <input type="number" id="cantidad_minima_mayorista" name="cantidad_minima_mayorista" value="1" required>
        </p>

        <p>
            <label for="stock_bodega">Stock Bodega:</label><br/>
            <input type="number" id="stock_bodega" name="stock_bodega" value="0" required>
        </p>

        <p>
            <label for="stock_local">Stock Local:</label><br/>
            <input type="number" id="stock_local" name="stock_local" value="0" required>
        </p>

        <p>
            <label for="stock_minimo">Stock Mínimo:</label><br/>
            <input type="number" id="stock_minimo" name="stock_minimo" value="5" required>
        </p>

        <p>
            <label for="material">Material:</label><br/>
            <input type="text" id="material" name="material">
        </p>

        <p>
            <label for="capacidad_ml">Capacidad (ml):</label><br/>
            <input type="number" id="capacidad_ml" name="capacidad_ml">
        </p>

        <p>
            <label for="uso">Uso:</label><br/>
            <input type="text" id="uso" name="uso">
        </p>

        <input type="submit" value="Guardar">
    </form>
<?php panel_fin_simple(); ?>
</body>
</html>
