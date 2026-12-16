<?php
require_once __DIR__ . "/sesion.php";
iniciarSesionUsuario();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$alimentoId = isset($_POST["alimento_id"]) && is_string($_POST["alimento_id"])
    ? filter_var($_POST["alimento_id"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])
    : false;
if ($alimentoId !== false) {
    try {
        require_once __DIR__ . "/../modelo/alimentos.php";
        require_once __DIR__ . "/../modelo/db.php";
        reclamarAlimentoSinPropietario($pdo, $alimentoId, (int) $_SESSION["usuario"]["id"]);
    } catch (PDOException $error) {
        error_log("Error al reclamar alimento: " . $error->getMessage());
    }
    header("Location: alimento.php?id=" . $alimentoId);
    exit;
}

header("Location: index.php#alimentos");
exit;
