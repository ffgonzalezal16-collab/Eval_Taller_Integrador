<?php
class Cliente_model {
    private $conexion;

    public function __construct() {
        // Realiza la conexión a la base de datos
        //nombre BD y credenciales
        $this->conexion = new PDO("mysql:host=localhost;dbname=eval_db;charset=utf8mb4", "root", "");//cambiar por el nombre de la bd , su usuario y pass
    }

    public function getCliente() { //esta función sirve para traer todos los cliente creados
        // Obtiene todos los cliente de la base de datos
        $query = "SELECT * FROM clientes";
        
        $statement = $this->conexion->query($query);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function insertcliente($rut_identificador, $razon_social, $giro, $telefono, $email, $direccion) { //aca hacemos el insert
        // Inserta un nuevo cliente en la base de datos
        $query = "INSERT INTO clientes (rut_identificador, razon_social, giro, telefono, email, direccion) VALUES (:rut_identificador, :razon_social, :giro, :telefono, :email, :direccion)";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':rut_identificador', $rut_identificador);
        $statement->bindParam(':razon_social', $razon_social);
        $statement->bindParam(':giro', $giro);
        $statement->bindParam(':telefono', $telefono);
        $statement->bindParam(':email', $email);
        $statement->bindParam(':direccion', $direccion);
        $result = $statement->execute();
        return $result;
    }

    public function getClienteById($id_cliente) { // trae los datos de un solo cliente para rellenar el formulario de editar
        $query = "SELECT * FROM clientes WHERE id_cliente = :id_cliente";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_cliente', $id_cliente);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function updateCliente($id_cliente, $rut_identificador, $razon_social, $giro, $telefono, $email, $direccion) { // actualiza el cliente
        $query = "UPDATE clientes SET rut_identificador = :rut_identificador, razon_social = :razon_social, giro = :giro, telefono = :telefono, email = :email, direccion = :direccion WHERE id_cliente = :id_cliente";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_cliente', $id_cliente);
        $statement->bindParam(':rut_identificador', $rut_identificador);
        $statement->bindParam(':razon_social', $razon_social);
        $statement->bindParam(':giro', $giro);
        $statement->bindParam(':telefono', $telefono);
        $statement->bindParam(':email', $email);
        $statement->bindParam(':direccion', $direccion);
        $result = $statement->execute();
        return $result;
    }

    public function deleteCliente($id_cliente) { // elimina el cliente
        $query = "DELETE FROM clientes WHERE id_cliente = :id_cliente";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_cliente', $id_cliente);
        $result = $statement->execute();
        return $result;
    }
}

?>