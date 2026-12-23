<?php
class Alerta_stock_model {
    private $conexion;

    public function __construct() {
        // Realiza la conexión a la base de datos
        //nombre BD y credenciales
        $this->conexion = new PDO("mysql:host=localhost;dbname=eval_db;charset=utf8mb4", "root", "");//cambiar por el nombre de la bd , su usuario y pass
    }

    public function getAlertaStock() { //esta función sirve para traer todos los registros de alertas_stock
        // Obtiene todos los registros de la base de datos
        $query = "SELECT * FROM alertas_stock";
        
        $statement = $this->conexion->query($query);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function insertAlertaStock($id_producto, $ubicacion, $stock_actual, $mensaje, $leida) { //aca hacemos el insert
        // Inserta un nuevo registro en la base de datos
        $query = "INSERT INTO alertas_stock (id_producto, ubicacion, stock_actual, mensaje, leida) VALUES (:id_producto, :ubicacion, :stock_actual, :mensaje, :leida)";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_producto', $id_producto);
        $statement->bindParam(':ubicacion', $ubicacion);
        $statement->bindParam(':stock_actual', $stock_actual);
        $statement->bindParam(':mensaje', $mensaje);
        $statement->bindParam(':leida', $leida);
        $result = $statement->execute();
        return $result;
    }

    public function getAlertaStockById($id_alerta) { // trae los datos de un solo registro para rellenar el formulario de editar
        $query = "SELECT * FROM alertas_stock WHERE id_alerta = :id_alerta";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_alerta', $id_alerta);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function updateAlertaStock($id_alerta, $id_producto, $ubicacion, $stock_actual, $mensaje, $leida) { // actualiza el registro
        $query = "UPDATE alertas_stock SET id_producto = :id_producto, ubicacion = :ubicacion, stock_actual = :stock_actual, mensaje = :mensaje, leida = :leida WHERE id_alerta = :id_alerta";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_alerta', $id_alerta);
        $statement->bindParam(':id_producto', $id_producto);
        $statement->bindParam(':ubicacion', $ubicacion);
        $statement->bindParam(':stock_actual', $stock_actual);
        $statement->bindParam(':mensaje', $mensaje);
        $statement->bindParam(':leida', $leida);
        $result = $statement->execute();
        return $result;
    }

    public function deleteAlertaStock($id_alerta) { // elimina el registro
        $query = "DELETE FROM alertas_stock WHERE id_alerta = :id_alerta";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_alerta', $id_alerta);
        $result = $statement->execute();
        return $result;
    }
}
?>
