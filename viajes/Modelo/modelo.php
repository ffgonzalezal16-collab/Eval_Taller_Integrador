<?php
class Viaje_model {
    private $conexion;

    public function __construct() {
        // Realiza la conexión a la base de datos
        //nombre BD y credenciales
        $this->conexion = new PDO("mysql:host=localhost;dbname=eval_db;charset=utf8mb4", "root", "");//cambiar por el nombre de la bd , su usuario y pass
    }

    public function getViaje() { //esta función sirve para traer todos los registros de viajes
        // Obtiene todos los registros de la base de datos
        $query = "SELECT * FROM viajes";
        
        $statement = $this->conexion->query($query);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function insertViaje($id_camion, $id_usuario, $fecha_salida, $fecha_regreso, $estado) { //aca hacemos el insert
        // Inserta un nuevo registro en la base de datos
        $query = "INSERT INTO viajes (id_camion, id_usuario, fecha_salida, fecha_regreso, estado) VALUES (:id_camion, :id_usuario, :fecha_salida, :fecha_regreso, :estado)";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_camion', $id_camion);
        $statement->bindParam(':id_usuario', $id_usuario);
        $statement->bindParam(':fecha_salida', $fecha_salida);
        $statement->bindParam(':fecha_regreso', $fecha_regreso);
        $statement->bindParam(':estado', $estado);
        $result = $statement->execute();
        return $result;
    }

    public function getViajeById($id_viaje) { // trae los datos de un solo registro para rellenar el formulario de editar
        $query = "SELECT * FROM viajes WHERE id_viaje = :id_viaje";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_viaje', $id_viaje);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function updateViaje($id_viaje, $id_camion, $id_usuario, $fecha_salida, $fecha_regreso, $estado) { // actualiza el registro
        $query = "UPDATE viajes SET id_camion = :id_camion, id_usuario = :id_usuario, fecha_salida = :fecha_salida, fecha_regreso = :fecha_regreso, estado = :estado WHERE id_viaje = :id_viaje";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_viaje', $id_viaje);
        $statement->bindParam(':id_camion', $id_camion);
        $statement->bindParam(':id_usuario', $id_usuario);
        $statement->bindParam(':fecha_salida', $fecha_salida);
        $statement->bindParam(':fecha_regreso', $fecha_regreso);
        $statement->bindParam(':estado', $estado);
        $result = $statement->execute();
        return $result;
    }

    public function deleteViaje($id_viaje) { // elimina el registro
        $query = "DELETE FROM viajes WHERE id_viaje = :id_viaje";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_viaje', $id_viaje);
        $result = $statement->execute();
        return $result;
    }
}
?>
