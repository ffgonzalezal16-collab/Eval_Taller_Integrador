<?php
class Producto_model {
    private $conexion;

    public function __construct() {
        // Realiza la conexión a la base de datos
        //nombre BD y credenciales
        $this->conexion = new PDO("mysql:host=localhost;dbname=eval_db", "root", "");//cambiar por el nombre de la bd , su usuario y pass
    }

    public function getProducto() { //esta función sirve para traer todos los registros de productos
        // Obtiene todos los registros de la base de datos
        $query = "SELECT * FROM productos";
        
        $statement = $this->conexion->query($query);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function insertProducto($id_categoria, $codigo_sku, $nombre, $descripcion, $imagen, $precio_compra, $precio_unitario, $precio_mayorista, $cantidad_minima_mayorista, $stock_bodega, $stock_local, $stock_minimo, $material, $capacidad_ml, $uso) { //aca hacemos el insert
        // Inserta un nuevo registro en la base de datos
        $query = "INSERT INTO productos (id_categoria, codigo_sku, nombre, descripcion, imagen, precio_compra, precio_unitario, precio_mayorista, cantidad_minima_mayorista, stock_bodega, stock_local, stock_minimo, material, capacidad_ml, uso) VALUES (:id_categoria, :codigo_sku, :nombre, :descripcion, :imagen, :precio_compra, :precio_unitario, :precio_mayorista, :cantidad_minima_mayorista, :stock_bodega, :stock_local, :stock_minimo, :material, :capacidad_ml, :uso)";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_categoria', $id_categoria);
        $statement->bindParam(':codigo_sku', $codigo_sku);
        $statement->bindParam(':nombre', $nombre);
        $statement->bindParam(':descripcion', $descripcion);
        $statement->bindParam(':imagen', $imagen);
        $statement->bindParam(':precio_compra', $precio_compra);
        $statement->bindParam(':precio_unitario', $precio_unitario);
        $statement->bindParam(':precio_mayorista', $precio_mayorista);
        $statement->bindParam(':cantidad_minima_mayorista', $cantidad_minima_mayorista);
        $statement->bindParam(':stock_bodega', $stock_bodega);
        $statement->bindParam(':stock_local', $stock_local);
        $statement->bindParam(':stock_minimo', $stock_minimo);
        $statement->bindParam(':material', $material);
        $statement->bindParam(':capacidad_ml', $capacidad_ml);
        $statement->bindParam(':uso', $uso);
        $result = $statement->execute();
        return $result;
    }

    public function getProductoById($id_producto) { // trae los datos de un solo registro para rellenar el formulario de editar
        $query = "SELECT * FROM productos WHERE id_producto = :id_producto";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_producto', $id_producto);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProducto($id_producto, $id_categoria, $codigo_sku, $nombre, $descripcion, $imagen, $precio_compra, $precio_unitario, $precio_mayorista, $cantidad_minima_mayorista, $stock_bodega, $stock_local, $stock_minimo, $material, $capacidad_ml, $uso) { // actualiza el registro
        $query = "UPDATE productos SET id_categoria = :id_categoria, codigo_sku = :codigo_sku, nombre = :nombre, descripcion = :descripcion, imagen = COALESCE(:imagen, imagen), precio_compra = :precio_compra, precio_unitario = :precio_unitario, precio_mayorista = :precio_mayorista, cantidad_minima_mayorista = :cantidad_minima_mayorista, stock_bodega = :stock_bodega, stock_local = :stock_local, stock_minimo = :stock_minimo, material = :material, capacidad_ml = :capacidad_ml, uso = :uso WHERE id_producto = :id_producto";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_producto', $id_producto);
        $statement->bindParam(':id_categoria', $id_categoria);
        $statement->bindParam(':codigo_sku', $codigo_sku);
        $statement->bindParam(':nombre', $nombre);
        $statement->bindParam(':descripcion', $descripcion);
        $statement->bindParam(':imagen', $imagen);
        $statement->bindParam(':precio_compra', $precio_compra);
        $statement->bindParam(':precio_unitario', $precio_unitario);
        $statement->bindParam(':precio_mayorista', $precio_mayorista);
        $statement->bindParam(':cantidad_minima_mayorista', $cantidad_minima_mayorista);
        $statement->bindParam(':stock_bodega', $stock_bodega);
        $statement->bindParam(':stock_local', $stock_local);
        $statement->bindParam(':stock_minimo', $stock_minimo);
        $statement->bindParam(':material', $material);
        $statement->bindParam(':capacidad_ml', $capacidad_ml);
        $statement->bindParam(':uso', $uso);
        $result = $statement->execute();
        return $result;
    }

    public function deleteProducto($id_producto) { // elimina el registro
        $query = "DELETE FROM productos WHERE id_producto = :id_producto";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_producto', $id_producto);
        $result = $statement->execute();
        return $result;
    }
}
?>
