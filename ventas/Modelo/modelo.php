<?php
class Venta_model {
    private $conexion;

    public function __construct() {
        // Realiza la conexión a la base de datos
        //nombre BD y credenciales
        $this->conexion = new PDO("mysql:host=localhost;dbname=eval_db", "root", "");//cambiar por el nombre de la bd , su usuario y pass
    }

    public function getVenta() { //esta función sirve para traer todos los registros de ventas
        // Obtiene todos los registros de la base de datos
        $query = "SELECT * FROM ventas";
        
        $statement = $this->conexion->query($query);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function insertVenta($id_cliente, $id_usuario, $tipo_documento, $estado_pago, $estado_pedido, $total) { //aca hacemos el insert
        // Inserta un nuevo registro en la base de datos
        $query = "INSERT INTO ventas (id_cliente, id_usuario, tipo_documento, estado_pago, estado_pedido, total) VALUES (:id_cliente, :id_usuario, :tipo_documento, :estado_pago, :estado_pedido, :total)";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_cliente', $id_cliente);
        $statement->bindParam(':id_usuario', $id_usuario);
        $statement->bindParam(':tipo_documento', $tipo_documento);
        $statement->bindParam(':estado_pago', $estado_pago);
        $statement->bindParam(':estado_pedido', $estado_pedido);
        $statement->bindParam(':total', $total);
        $result = $statement->execute();
        return $result;
    }

    public function getVentaById($id_venta) { // trae los datos de un solo registro para rellenar el formulario de editar
        $query = "SELECT * FROM ventas WHERE id_venta = :id_venta";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_venta', $id_venta);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function updateVenta($id_venta, $id_cliente, $id_usuario, $tipo_documento, $estado_pago, $estado_pedido, $total) { // actualiza el registro
        $query = "UPDATE ventas SET id_cliente = :id_cliente, id_usuario = :id_usuario, tipo_documento = :tipo_documento, estado_pago = :estado_pago, estado_pedido = :estado_pedido, total = :total WHERE id_venta = :id_venta";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_venta', $id_venta);
        $statement->bindParam(':id_cliente', $id_cliente);
        $statement->bindParam(':id_usuario', $id_usuario);
        $statement->bindParam(':tipo_documento', $tipo_documento);
        $statement->bindParam(':estado_pago', $estado_pago);
        $statement->bindParam(':estado_pedido', $estado_pedido);
        $statement->bindParam(':total', $total);
        $result = $statement->execute();
        return $result;
    }

    public function deleteVenta($id_venta) { // elimina el registro
        $query = "DELETE FROM ventas WHERE id_venta = :id_venta";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':id_venta', $id_venta);
        $result = $statement->execute();
        return $result;
    }
}
?>
