<?php
class Detalle_compra_model {
    private $conexion;

    public function __construct() {
        // Realiza la conexión a la base de datos
        //nombre BD y credenciales
        $this->conexion = new PDO("mysql:host=localhost;dbname=eval_db;charset=utf8mb4", "root", "");//cambiar por el nombre de la bd , su usuario y pass
    }

    public function getDetalleCompra() { //esta función sirve para traer todos los registros de detalle_compras
        // Obtiene todos los registros de la base de datos
        $query = "SELECT * FROM detalle_compras";
        
        $statement = $this->conexion->query($query);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function insertDetalleCompra($id_compra, $id_producto, $cantidad, $costo_unitario, $subtotal) { //aca hacemos el insert
        // Inserta un nuevo registro en la base de datos
        $query = "INSERT INTO detalle_compras (id_compra, id_producto, cantidad, costo_unitario, subtotal) VALUES (:id_compra, :id_producto, :cantidad, :costo_unitario, :subtotal)";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_compra', $id_compra);
        $statement->bindParam(':id_producto', $id_producto);
        $statement->bindParam(':cantidad', $cantidad);
        $statement->bindParam(':costo_unitario', $costo_unitario);
        $statement->bindParam(':subtotal', $subtotal);
        $result = $statement->execute();
        return $result;
    }

    public function getDetalleCompraById($id_detalle_compra) { // trae los datos de un solo registro para rellenar el formulario de editar
        $query = "SELECT * FROM detalle_compras WHERE id_detalle_compra = :id_detalle_compra";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_detalle_compra', $id_detalle_compra);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function updateDetalleCompra($id_detalle_compra, $id_compra, $id_producto, $cantidad, $costo_unitario, $subtotal) { // actualiza el registro
        $query = "UPDATE detalle_compras SET id_compra = :id_compra, id_producto = :id_producto, cantidad = :cantidad, costo_unitario = :costo_unitario, subtotal = :subtotal WHERE id_detalle_compra = :id_detalle_compra";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_detalle_compra', $id_detalle_compra);
        $statement->bindParam(':id_compra', $id_compra);
        $statement->bindParam(':id_producto', $id_producto);
        $statement->bindParam(':cantidad', $cantidad);
        $statement->bindParam(':costo_unitario', $costo_unitario);
        $statement->bindParam(':subtotal', $subtotal);
        $result = $statement->execute();
        return $result;
    }

    public function deleteDetalleCompra($id_detalle_compra) { // elimina el registro
        $query = "DELETE FROM detalle_compras WHERE id_detalle_compra = :id_detalle_compra";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_detalle_compra', $id_detalle_compra);
        $result = $statement->execute();
        return $result;
    }
}
?>
