<?php
class Detalle_venta_model {
    private $conexion;

    public function __construct() {
        // Realiza la conexión a la base de datos
        //nombre BD y credenciales
        $this->conexion = new PDO("mysql:host=localhost;dbname=eval_db;charset=utf8mb4", "root", "");//cambiar por el nombre de la bd , su usuario y pass
    }

    public function getDetalleVenta() { //esta función sirve para traer todos los registros de detalle_ventas
        // Obtiene todos los registros de la base de datos
        $query = "SELECT * FROM detalle_ventas";
        
        $statement = $this->conexion->query($query);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function insertDetalleVenta($id_venta, $id_producto, $cantidad, $precio_unitario, $subtotal) { //aca hacemos el insert
        // Inserta un nuevo registro en la base de datos
        $query = "INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, subtotal) VALUES (:id_venta, :id_producto, :cantidad, :precio_unitario, :subtotal)";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_venta', $id_venta);
        $statement->bindParam(':id_producto', $id_producto);
        $statement->bindParam(':cantidad', $cantidad);
        $statement->bindParam(':precio_unitario', $precio_unitario);
        $statement->bindParam(':subtotal', $subtotal);
        $result = $statement->execute();
        return $result;
    }

    public function getDetalleVentaById($id_detalle_venta) { // trae los datos de un solo registro para rellenar el formulario de editar
        $query = "SELECT * FROM detalle_ventas WHERE id_detalle_venta = :id_detalle_venta";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_detalle_venta', $id_detalle_venta);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function updateDetalleVenta($id_detalle_venta, $id_venta, $id_producto, $cantidad, $precio_unitario, $subtotal) { // actualiza el registro
        $query = "UPDATE detalle_ventas SET id_venta = :id_venta, id_producto = :id_producto, cantidad = :cantidad, precio_unitario = :precio_unitario, subtotal = :subtotal WHERE id_detalle_venta = :id_detalle_venta";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_detalle_venta', $id_detalle_venta);
        $statement->bindParam(':id_venta', $id_venta);
        $statement->bindParam(':id_producto', $id_producto);
        $statement->bindParam(':cantidad', $cantidad);
        $statement->bindParam(':precio_unitario', $precio_unitario);
        $statement->bindParam(':subtotal', $subtotal);
        $result = $statement->execute();
        return $result;
    }

    public function deleteDetalleVenta($id_detalle_venta) { // elimina el registro
        $query = "DELETE FROM detalle_ventas WHERE id_detalle_venta = :id_detalle_venta";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_detalle_venta', $id_detalle_venta);
        $result = $statement->execute();
        return $result;
    }
}
?>
