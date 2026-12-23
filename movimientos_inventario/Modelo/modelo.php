<?php
class Movimiento_inventario_model {
    private $conexion;

    public function __construct() {
        // Realiza la conexión a la base de datos
        //nombre BD y credenciales
        $this->conexion = new PDO("mysql:host=localhost;dbname=eval_db;charset=utf8mb4", "root", "");//cambiar por el nombre de la bd , su usuario y pass
    }

    public function getMovimientoInventario() { //esta función sirve para traer todos los registros de movimientos_inventario
        // Obtiene todos los registros de la base de datos
        $query = "SELECT * FROM movimientos_inventario";
        
        $statement = $this->conexion->query($query);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function insertMovimientoInventario($id_producto, $id_usuario, $tipo, $origen, $destino, $cantidad, $motivo) { //aca hacemos el insert
        // Inserta un nuevo registro en la base de datos
        $query = "INSERT INTO movimientos_inventario (id_producto, id_usuario, tipo, origen, destino, cantidad, motivo) VALUES (:id_producto, :id_usuario, :tipo, :origen, :destino, :cantidad, :motivo)";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_producto', $id_producto);
        $statement->bindParam(':id_usuario', $id_usuario);
        $statement->bindParam(':tipo', $tipo);
        $statement->bindParam(':origen', $origen);
        $statement->bindParam(':destino', $destino);
        $statement->bindParam(':cantidad', $cantidad);
        $statement->bindParam(':motivo', $motivo);
        $result = $statement->execute();
        return $result;
    }

    public function getMovimientoInventarioById($id_movimiento) { // trae los datos de un solo registro para rellenar el formulario de editar
        $query = "SELECT * FROM movimientos_inventario WHERE id_movimiento = :id_movimiento";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_movimiento', $id_movimiento);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function updateMovimientoInventario($id_movimiento, $id_producto, $id_usuario, $tipo, $origen, $destino, $cantidad, $motivo) { // actualiza el registro
        $query = "UPDATE movimientos_inventario SET id_producto = :id_producto, id_usuario = :id_usuario, tipo = :tipo, origen = :origen, destino = :destino, cantidad = :cantidad, motivo = :motivo WHERE id_movimiento = :id_movimiento";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_movimiento', $id_movimiento);
        $statement->bindParam(':id_producto', $id_producto);
        $statement->bindParam(':id_usuario', $id_usuario);
        $statement->bindParam(':tipo', $tipo);
        $statement->bindParam(':origen', $origen);
        $statement->bindParam(':destino', $destino);
        $statement->bindParam(':cantidad', $cantidad);
        $statement->bindParam(':motivo', $motivo);
        $result = $statement->execute();
        return $result;
    }

    public function deleteMovimientoInventario($id_movimiento) { // elimina el registro
        $query = "DELETE FROM movimientos_inventario WHERE id_movimiento = :id_movimiento";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_movimiento', $id_movimiento);
        $result = $statement->execute();
        return $result;
    }
}
?>
