<?php
class Usuario_model {
    private $conexion;

    public function __construct() {
        // Realiza la conexión a la base de datos
        //nombre BD y credenciales
        $this->conexion = new PDO("mysql:host=localhost;dbname=eval_db;charset=utf8mb4", "root", "");//cambiar por el nombre de la bd , su usuario y pass
    }

    public function getUsuario() { //esta función sirve para traer todos los usuario creados
        // Obtiene todos los usuario de la base de datos
        $query = "SELECT * FROM usuarios";
        
        $statement = $this->conexion->query($query);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

 

    public function insertusuario($id_rol, $nombre, $apellido, $genero, $fecha_nacimiento, $email, $telefono, $password, $estado, $id_cliente = null) { //aca hacemos el insert
        // Inserta un nuevo usuario en la base de datos
        $query = "INSERT INTO usuarios (id_rol, id_cliente, nombre, apellido, genero, fecha_nacimiento, email, telefono, password, estado) VALUES (:id_rol, :id_cliente, :nombre, :apellido, :genero, :fecha_nacimiento, :email, :telefono, :password, :estado)";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_rol', $id_rol);
        $statement->bindParam(':id_cliente', $id_cliente);
        $statement->bindParam(':nombre', $nombre);
        $statement->bindParam(':apellido', $apellido);
        $statement->bindParam(':genero', $genero);
        $statement->bindParam(':fecha_nacimiento', $fecha_nacimiento);
        $statement->bindParam(':email', $email);
        $statement->bindParam(':telefono', $telefono);
        $statement->bindParam(':password', $password);
        $statement->bindParam(':estado', $estado);
        $result = $statement->execute();
        return $result;
    }

    public function getUsuarioById($id_usuario) { // trae los datos de un solo usuario para rellenar el formulario de editar
        $query = "SELECT * FROM usuarios WHERE id_usuario = :id_usuario";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_usuario', $id_usuario);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function updateUsuario($id_usuario, $id_rol, $nombre, $apellido, $genero, $fecha_nacimiento, $email, $telefono, $password, $estado, $id_cliente = null) { // actualiza el usuario
        $query = "UPDATE usuarios SET id_rol = :id_rol, id_cliente = :id_cliente, nombre = :nombre, apellido = :apellido, genero = :genero, fecha_nacimiento = :fecha_nacimiento, email = :email, telefono = :telefono, password = :password, estado = :estado WHERE id_usuario = :id_usuario";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_usuario', $id_usuario);
        $statement->bindParam(':id_rol', $id_rol);
        $statement->bindParam(':id_cliente', $id_cliente);
        $statement->bindParam(':nombre', $nombre);
        $statement->bindParam(':apellido', $apellido);
        $statement->bindParam(':genero', $genero);
        $statement->bindParam(':fecha_nacimiento', $fecha_nacimiento);
        $statement->bindParam(':email', $email);
        $statement->bindParam(':telefono', $telefono);
        $statement->bindParam(':password', $password);
        $statement->bindParam(':estado', $estado);
        $result = $statement->execute();
        return $result;
    }

    public function deleteUsuario($id_usuario) { // elimina el usuario
        $query = "DELETE FROM usuarios WHERE id_usuario = :id_usuario";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_usuario', $id_usuario);
        $result = $statement->execute();
        return $result;
    }

   
}
?>