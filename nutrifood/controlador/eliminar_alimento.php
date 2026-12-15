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

$idAlimento = isset($_POST["id"]) && is_string($_POST["id"])
    ? filter_var($_POST["id"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])
    : false;

if ($idAlimento === false) {
    header("Location: index.php");
    exit;
}

require_once __DIR__ . "/../modelo/alimentos.php";
require_once __DIR__ . "/gestion_alimentos.php";

try {
    require_once __DIR__ . "/../modelo/db.php";
    $usuarioId = (int) $_SESSION["usuario"]["id"];
    $alimento = obtenerAlimentoPropio($pdo, $idAlimento, $usuarioId);

    if ($alimento && eliminarAlimentoPropio($pdo, $idAlimento, $usuarioId)) {
        eliminarImagenAlimento($alimento["imagen"]);
    }
} catch (PDOException $error) {
    error_log("Error al eliminar un alimento de NutriFood: " . $error->getMessage());
}

header("Location: index.php#alimentos");
exit;
