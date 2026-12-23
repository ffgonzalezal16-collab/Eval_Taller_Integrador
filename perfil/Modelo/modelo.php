<?php
require_once __DIR__ . '/../../config/auth.php';

class Perfil_model {
    private $db;
    public function __construct() { $this->db = db(); }

    public function getUsuario($id) {
        $st = $this->db->prepare("SELECT u.*, r.nombre_rol FROM usuarios u INNER JOIN roles r ON r.id_rol = u.id_rol WHERE u.id_usuario = :id");
        $st->execute([':id' => $id]);
        return $st->fetch();
    }

    // Solo datos personales: el rol, el estado y el cliente NO se pueden cambiar desde aquí
    public function actualizarDatos($id, $nombre, $apellido, $telefono, $email) {
        $st = $this->db->prepare("UPDATE usuarios SET nombre = :n, apellido = :a, telefono = :t, email = :e WHERE id_usuario = :id");
        $st->execute([':n' => $nombre, ':a' => $apellido, ':t' => $telefono, ':e' => $email, ':id' => $id]);
    }

    public function actualizarFoto($id, $ruta) {
        $st = $this->db->prepare("UPDATE usuarios SET foto = :f WHERE id_usuario = :id");
        $st->execute([':f' => $ruta, ':id' => $id]);
    }

    public function getHashClave($id) {
        $st = $this->db->prepare("SELECT password FROM usuarios WHERE id_usuario = :id");
        $st->execute([':id' => $id]);
        return $st->fetchColumn();
    }

    public function cambiarClave($id, $nueva) {
        $st = $this->db->prepare("UPDATE usuarios SET password = :p WHERE id_usuario = :id");
        $st->execute([':p' => password_hash($nueva, PASSWORD_BCRYPT), ':id' => $id]);
    }
}
?>
