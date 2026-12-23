<?php
class Compra_model {
    private $conexion;

    public function __construct() {
        // Realiza la conexión a la base de datos
        //nombre BD y credenciales
        $this->conexion = new PDO("mysql:host=localhost;dbname=eval_db;charset=utf8mb4", "root", "");//cambiar por el nombre de la bd , su usuario y pass
    }

    public function getCompra() { //esta función sirve para traer todos los registros de compras
        // Obtiene todos los registros de la base de datos
        $query = "SELECT * FROM compras";
        
        $statement = $this->conexion->query($query);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function insertCompra($id_proveedor, $id_usuario, $num_factura, $total) { //aca hacemos el insert
        // Inserta un nuevo registro en la base de datos
        $query = "INSERT INTO compras (id_proveedor, id_usuario, num_factura, total) VALUES (:id_proveedor, :id_usuario, :num_factura, :total)";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_proveedor', $id_proveedor);
        $statement->bindParam(':id_usuario', $id_usuario);
        $statement->bindParam(':num_factura', $num_factura);
        $statement->bindParam(':total', $total);
        $result = $statement->execute();
        return $result;
    }

    public function getCompraById($id_compra) { // trae los datos de un solo registro para rellenar el formulario de editar
        $query = "SELECT * FROM compras WHERE id_compra = :id_compra";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_compra', $id_compra);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function updateCompra($id_compra, $id_proveedor, $id_usuario, $num_factura, $total) { // actualiza el registro
        $query = "UPDATE compras SET id_proveedor = :id_proveedor, id_usuario = :id_usuario, num_factura = :num_factura, total = :total WHERE id_compra = :id_compra";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_compra', $id_compra);
        $statement->bindParam(':id_proveedor', $id_proveedor);
        $statement->bindParam(':id_usuario', $id_usuario);
        $statement->bindParam(':num_factura', $num_factura);
        $statement->bindParam(':total', $total);
        $result = $statement->execute();
        return $result;
    }

    public function deleteCompra($id_compra) { // elimina el registro
        $query = "DELETE FROM compras WHERE id_compra = :id_compra";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_compra', $id_compra);
        $result = $statement->execute();
        return $result;
    }
}
?>
