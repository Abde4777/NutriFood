<?php
require_once __DIR__ . "/sesion.php";
iniciarSesionUsuario();

if (isset($_SESSION["usuario"]["id"])) {
    try {
        require_once __DIR__ . "/../modelo/usuarios.php";
        require_once __DIR__ . "/../modelo/db.php";
        borrarTokenRecordar($pdo, (int) $_SESSION["usuario"]["id"]);
    } catch (PDOException $error) {
        error_log("Error al eliminar el token de sesión: " . $error->getMessage());
    }
}

cerrarSesionUsuario();
header("Location: index.php");
exit;