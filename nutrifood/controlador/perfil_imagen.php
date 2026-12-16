<?php
function guardarFotoUsuario($archivo)
{
    if (!isset($archivo["error"]) || $archivo["error"] !== UPLOAD_ERR_OK) {
        return false;
    }

    if ($archivo["size"] > 5 * 1024 * 1024) {
        return false;
    }

    $informacionImagen = getimagesize($archivo["tmp_name"]);
    if ($informacionImagen === false) {
        return false;
    }

    $extensionesPermitidas = [
        IMAGETYPE_JPEG => "jpg",
        IMAGETYPE_PNG => "png",
        IMAGETYPE_WEBP => "webp",
    ];
    if (!isset($extensionesPermitidas[$informacionImagen[2]])) {
        return false;
    }

    $nombreFoto = uniqid("usuario_", true) . "." . $extensionesPermitidas[$informacionImagen[2]];
    $rutaFoto = __DIR__ . "/../images/Usuarios/" . $nombreFoto;

    if (!move_uploaded_file($archivo["tmp_name"], $rutaFoto)) {
        return false;
    }

    return $nombreFoto;
}

function eliminarFotoUsuario($nombreFoto)
{
    // Solo eliminamos fotos subidas por esta función.
    if (!is_string($nombreFoto) || strpos($nombreFoto, "usuario_") !== 0) {
        return;
    }

    $rutaFoto = __DIR__ . "/../images/Usuarios/" . basename($nombreFoto);
    if (is_file($rutaFoto)) {
        unlink($rutaFoto);
    }
}