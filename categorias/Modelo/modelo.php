<?php
class Categoria_model {
    private $conexion;

    public function __construct() {
        // Realiza la conexión a la base de datos
        //nombre BD y credenciales
        $this->conexion = new PDO("mysql:host=localhost;dbname=eval_db;charset=utf8mb4", "root", "");//cambiar por el nombre de la bd , su usuario y pass
    }

    public function getCategoria() { //esta función sirve para traer todos los registros de categorias
        // Obtiene todos los registros de la base de datos
        $query = "SELECT * FROM categorias";
        
        $statement = $this->conexion->query($query);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function insertCategoria($nombre, $descripcion) { //aca hacemos el insert
        // Inserta un nuevo registro en la base de datos
        $query = "INSERT INTO categorias (nombre, descripcion) VALUES (:nombre, :descripcion)";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':nombre', $nombre);
        $statement->bindParam(':descripcion', $descripcion);
        $result = $statement->execute();
        return $result;
    }

    public function getCategoriaById($id_categoria) { // trae los datos de un solo registro para rellenar el formulario de editar
        $query = "SELECT * FROM categorias WHERE id_categoria = :id_categoria";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_categoria', $id_categoria);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function updateCategoria($id_categoria, $nombre, $descripcion) { // actualiza el registro
        $query = "UPDATE categorias SET nombre = :nombre, descripcion = :descripcion WHERE id_categoria = :id_categoria";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_categoria', $id_categoria);
        $statement->bindParam(':nombre', $nombre);
        $statement->bindParam(':descripcion', $descripcion);
        $result = $statement->execute();
        return $result;
    }

    public function deleteCategoria($id_categoria) { // elimina el registro
        $query = "DELETE FROM categorias WHERE id_categoria = :id_categoria";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_categoria', $id_categoria);
        $result = $statement->execute();
        return $result;
    }
}
?>
