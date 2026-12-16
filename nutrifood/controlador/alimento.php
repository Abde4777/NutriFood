<?php
require_once __DIR__ . "/sesion.php";
iniciarSesionUsuario();
$usuarioActual = isset($_SESSION["usuario"]) ? $_SESSION["usuario"] : null;

require_once __DIR__ . "/../modelo/alimentos.php";

$idSolicitado = isset($_GET["id"]) && is_string($_GET["id"])
    ? filter_var($_GET["id"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])
    : false;
$alimentoSeleccionado = null;
$esPropietario = false;
$alimentoSinPropietario = false;
$errorBaseDatos = false;

if ($idSolicitado !== false) {
    try {
        require_once __DIR__ . "/../modelo/db.php";
        $alimentoSeleccionado = obtenerAlimentoPorId($pdo, $idSolicitado);
        $esPropietario = $alimentoSeleccionado
            && $usuarioActual !== null
            && (int) $alimentoSeleccionado["usuario_id"] === (int) $usuarioActual["id"];
        $alimentoSinPropietario = $alimentoSeleccionado
            && $alimentoSeleccionado["usuario_id"] === null;
    } catch (PDOException $error) {
        error_log("Error al cargar un alimento de NutriFood: " . $error->getMessage());
        http_response_code(500);
        $errorBaseDatos = true;
    }
}

if ($alimentoSeleccionado === false || $idSolicitado === false) {
    $alimentoSeleccionado = null;
}

if ($alimentoSeleccionado === null && !$errorBaseDatos) {
    http_response_code(404);
}

require __DIR__ . "/../vista/alimento.php";
