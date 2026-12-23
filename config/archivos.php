<?php
// Subida de imágenes: se guarda el archivo en uploads/<carpeta>/ y en la BD solo la ruta
require_once __DIR__ . '/conexion.php';

// Devuelve la ruta relativa (uploads/carpeta/archivo.ext) o null si no se subió nada.
// Lanza RuntimeException con un mensaje claro si el archivo no es válido.
function guardar_imagen($archivo, $carpeta) {
    if (!is_array($archivo) || ($archivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('No se pudo subir el archivo (código ' . $archivo['error'] . ').');
    }
    if ($archivo['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('La imagen no puede pesar más de 2 MB.');
    }
    $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($archivo['tmp_name']);
    if (!isset($permitidos[$mime]) || @getimagesize($archivo['tmp_name']) === false) {
        throw new RuntimeException('El archivo debe ser una imagen JPG, PNG o WEBP.');
    }
    $carpeta = preg_replace('/[^a-z_]/', '', $carpeta);
    $destinoDir = __DIR__ . '/../uploads/' . $carpeta;
    if (!is_dir($destinoDir)) {
        mkdir($destinoDir, 0775, true);
    }
    $nombre = bin2hex(random_bytes(8)) . '.' . $permitidos[$mime];
    if (!move_uploaded_file($archivo['tmp_name'], $destinoDir . '/' . $nombre)) {
        throw new RuntimeException('No se pudo guardar la imagen en el servidor.');
    }
    return 'uploads/' . $carpeta . '/' . $nombre;
}

// Borra un archivo subido anteriormente (solo dentro de uploads/)
function borrar_archivo($ruta) {
    if ($ruta && strpos($ruta, 'uploads/') === 0 && strpos($ruta, '..') === false) {
        $f = __DIR__ . '/../' . $ruta;
        if (is_file($f)) { @unlink($f); }
    }
}

// URL pública de una imagen guardada (o null)
function url_imagen($ruta) {
    return $ruta ? BASE_URL . '/' . ltrim($ruta, '/') : null;
}
?>
