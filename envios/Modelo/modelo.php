<?php
class Envio_model {
    private $conexion;

    public function __construct() {
        // Realiza la conexión a la base de datos
        //nombre BD y credenciales
        $this->conexion = new PDO("mysql:host=localhost;dbname=eval_db;charset=utf8mb4", "root", "");//cambiar por el nombre de la bd , su usuario y pass
    }

    public function getEnvio() { //esta función sirve para traer todos los registros de envios
        // Obtiene todos los registros de la base de datos
        $query = "SELECT * FROM envios";
        
        $statement = $this->conexion->query($query);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function insertEnvio($id_venta, $id_viaje) { //aca se llama al procedimiento almacenado que crea el envio
        // Crea un nuevo envio usando el procedimiento sp_crear_envio (copia la direccion del cliente y valida la venta)
        $query = "CALL sp_crear_envio(:id_venta, :id_viaje)";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_venta', $id_venta);
        $statement->bindParam(':id_viaje', $id_viaje);
        $result = $statement->execute();
        $statement->closeCursor();
        return $result;
    }

    public function getEnvioById($id_envio) { // trae los datos de un solo registro para rellenar el formulario de editar
        $query = "SELECT * FROM envios WHERE id_envio = :id_envio";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_envio', $id_envio);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function updateEnvio($id_envio, $id_venta, $id_viaje, $direccion_entrega, $estado, $fecha_entrega) { // actualiza el registro
        $query = "UPDATE envios SET id_venta = :id_venta, id_viaje = :id_viaje, direccion_entrega = :direccion_entrega, estado = :estado, fecha_entrega = :fecha_entrega WHERE id_envio = :id_envio";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_envio', $id_envio);
        $statement->bindParam(':id_venta', $id_venta);
        $statement->bindParam(':id_viaje', $id_viaje);
        $statement->bindParam(':direccion_entrega', $direccion_entrega);
        $statement->bindParam(':estado', $estado);
        $statement->bindParam(':fecha_entrega', $fecha_entrega);
        $result = $statement->execute();
        return $result;
    }

    public function deleteEnvio($id_envio) { // elimina el registro
        $query = "DELETE FROM envios WHERE id_envio = :id_envio";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_envio', $id_envio);
        $result = $statement->execute();
        return $result;
    }
}
?>
