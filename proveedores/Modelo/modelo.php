<?php
class Proveedor_model {
    private $conexion;

    public function __construct() {
        // Realiza la conexión a la base de datos
        //nombre BD y credenciales
        $this->conexion = new PDO("mysql:host=localhost;dbname=eval_db;charset=utf8mb4", "root", "");//cambiar por el nombre de la bd , su usuario y pass
    }

    public function getProveedor() { //esta función sirve para traer todos los registros de proveedores
        // Obtiene todos los registros de la base de datos
        $query = "SELECT * FROM proveedores";
        
        $statement = $this->conexion->query($query);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function insertProveedor($rut_identificador, $razon_social, $telefono, $email, $direccion) { //aca hacemos el insert
        // Inserta un nuevo registro en la base de datos
        $query = "INSERT INTO proveedores (rut_identificador, razon_social, telefono, email, direccion) VALUES (:rut_identificador, :razon_social, :telefono, :email, :direccion)";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':rut_identificador', $rut_identificador);
        $statement->bindParam(':razon_social', $razon_social);
        $statement->bindParam(':telefono', $telefono);
        $statement->bindParam(':email', $email);
        $statement->bindParam(':direccion', $direccion);
        $result = $statement->execute();
        return $result;
    }

    public function getProveedorById($id_proveedor) { // trae los datos de un solo registro para rellenar el formulario de editar
        $query = "SELECT * FROM proveedores WHERE id_proveedor = :id_proveedor";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_proveedor', $id_proveedor);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProveedor($id_proveedor, $rut_identificador, $razon_social, $telefono, $email, $direccion) { // actualiza el registro
        $query = "UPDATE proveedores SET rut_identificador = :rut_identificador, razon_social = :razon_social, telefono = :telefono, email = :email, direccion = :direccion WHERE id_proveedor = :id_proveedor";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_proveedor', $id_proveedor);
        $statement->bindParam(':rut_identificador', $rut_identificador);
        $statement->bindParam(':razon_social', $razon_social);
        $statement->bindParam(':telefono', $telefono);
        $statement->bindParam(':email', $email);
        $statement->bindParam(':direccion', $direccion);
        $result = $statement->execute();
        return $result;
    }

    public function deleteProveedor($id_proveedor) { // elimina el registro
        $query = "DELETE FROM proveedores WHERE id_proveedor = :id_proveedor";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_proveedor', $id_proveedor);
        $result = $statement->execute();
        return $result;
    }
}
?>
