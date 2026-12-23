<?php
require_once __DIR__ . '/../../config/auth.php';

class Portal_model {
    private $db;
    public function __construct() { $this->db = db(); }

    public function getCliente($id) {
        $st = $this->db->prepare("SELECT * FROM clientes WHERE id_cliente = :id");
        $st->execute([':id' => $id]);
        return $st->fetch();
    }

    // Solo campos editables por el cliente: NO incluye rut, razón social ni giro
    public function actualizarContacto($idCliente, $telefono, $emailContacto, $direccion) {
        $st = $this->db->prepare("UPDATE clientes SET telefono = :t, email = :e, direccion = :d WHERE id_cliente = :id");
        $st->execute([':t' => $telefono, ':e' => $emailContacto, ':d' => $direccion, ':id' => $idCliente]);
    }

    public function actualizarEmailLogin($idUsuario, $email) {
        $st = $this->db->prepare("UPDATE usuarios SET email = :e WHERE id_usuario = :id");
        $st->execute([':e' => $email, ':id' => $idUsuario]);
    }

    public function actualizarLogo($idCliente, $ruta) {
        $st = $this->db->prepare("UPDATE clientes SET logo = :l WHERE id_cliente = :id");
        $st->execute([':l' => $ruta, ':id' => $idCliente]);
    }

    public function getHashClave($idUsuario) {
        $st = $this->db->prepare("SELECT password FROM usuarios WHERE id_usuario = :id");
        $st->execute([':id' => $idUsuario]);
        return $st->fetchColumn();
    }

    public function cambiarClave($idUsuario, $nuevaClave) {
        $st = $this->db->prepare("UPDATE usuarios SET password = :p WHERE id_usuario = :id");
        $st->execute([':p' => password_hash($nuevaClave, PASSWORD_BCRYPT), ':id' => $idUsuario]);
    }
}
?>
