<?php
class Rol_model {
    private $conexion;

    public function __construct() {
        // Realiza la conexión a la base de datos
        //nombre BD y credenciales
        $this->conexion = new PDO("mysql:host=localhost;dbname=eval_db;charset=utf8mb4", "root", "");//cambiar por el nombre de la bd , su usuario y pass
    }

    public function getRol() { //esta función sirve para traer todos los registros de roles
        // Obtiene todos los registros de la base de datos
        $query = "SELECT * FROM roles";
        
        $statement = $this->conexion->query($query);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function insertRol($nombre_rol) { //aca hacemos el insert
        // Inserta un nuevo registro en la base de datos
        $query = "INSERT INTO roles (nombre_rol) VALUES (:nombre_rol)";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':nombre_rol', $nombre_rol);
        $result = $statement->execute();
        return $result;
    }

    public function getRolById($id_rol) { // trae los datos de un solo registro para rellenar el formulario de editar
        $query = "SELECT * FROM roles WHERE id_rol = :id_rol";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_rol', $id_rol);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function updateRol($id_rol, $nombre_rol) { // actualiza el registro
        $query = "UPDATE roles SET nombre_rol = :nombre_rol WHERE id_rol = :id_rol";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_rol', $id_rol);
        $statement->bindParam(':nombre_rol', $nombre_rol);
        $result = $statement->execute();
        return $result;
    }

    public function deleteRol($id_rol) { // elimina el registro
        $query = "DELETE FROM roles WHERE id_rol = :id_rol";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_rol', $id_rol);
        $result = $statement->execute();
        return $result;
    }
}
?>
