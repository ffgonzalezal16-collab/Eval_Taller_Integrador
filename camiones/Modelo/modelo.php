<?php
class Camion_model {
    private $conexion;

    public function __construct() {
        // Realiza la conexión a la base de datos
        //nombre BD y credenciales
        $this->conexion = new PDO("mysql:host=localhost;dbname=eval_db;charset=utf8mb4", "root", "");//cambiar por el nombre de la bd , su usuario y pass
    }

    public function getCamion() { //esta función sirve para traer todos los registros de camiones
        // Obtiene todos los registros de la base de datos
        $query = "SELECT * FROM camiones";
        
        $statement = $this->conexion->query($query);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function insertCamion($patente, $descripcion, $estado) { //aca hacemos el insert
        // Inserta un nuevo registro en la base de datos
        $query = "INSERT INTO camiones (patente, descripcion, estado) VALUES (:patente, :descripcion, :estado)";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':patente', $patente);
        $statement->bindParam(':descripcion', $descripcion);
        $statement->bindParam(':estado', $estado);
        $result = $statement->execute();
        return $result;
    }

    public function getCamionById($id_camion) { // trae los datos de un solo registro para rellenar el formulario de editar
        $query = "SELECT * FROM camiones WHERE id_camion = :id_camion";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_camion', $id_camion);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function updateCamion($id_camion, $patente, $descripcion, $estado) { // actualiza el registro
        $query = "UPDATE camiones SET patente = :patente, descripcion = :descripcion, estado = :estado WHERE id_camion = :id_camion";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_camion', $id_camion);
        $statement->bindParam(':patente', $patente);
        $statement->bindParam(':descripcion', $descripcion);
        $statement->bindParam(':estado', $estado);
        $result = $statement->execute();
        return $result;
    }

    public function deleteCamion($id_camion) { // elimina el registro
        $query = "DELETE FROM camiones WHERE id_camion = :id_camion";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_camion', $id_camion);
        $result = $statement->execute();
        return $result;
    }
}
?>
