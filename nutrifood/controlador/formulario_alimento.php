<?php
require_once __DIR__ . "/sesion.php";
iniciarSesionUsuario();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../modelo/alimentos.php";
require_once __DIR__ . "/gestion_alimentos.php";

$idSolicitado = isset($_GET["id"]) && is_string($_GET["id"])
    ? filter_var($_GET["id"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])
    : false;
if (!isset($modoEdicion)) {
    $modoEdicion = false;
}
$usuarioId = (int) $_SESSION["usuario"]["id"];
$categorias = [];
$alimentoActual = null;
$errores = [];
$errorBaseDatos = false;
$datosAlimento = [
    "nombre" => "",
    "descripcion" => "",
    "ingredientes" => "",
    "categoria_id" => "",
    "kcal" => "",
    "grasas" => "",
    "grasas_saturadas" => "",
    "hidratos" => "",
    "azucares" => "",
    "fibra" => "",
    "proteinas" => "",
    "sal" => "",
];

if (($modoEdicion && $idSolicitado === false) || (!$modoEdicion && isset($_GET["id"]))) {
    header("Location: index.php");
    exit;
}

try {
    require_once __DIR__ . "/../modelo/db.php";
    $categorias = obtenerCategorias($pdo);

    if ($modoEdicion) {
        $alimentoActual = obtenerAlimentoPropio($pdo, $idSolicitado, $usuarioId);
        if (!$alimentoActual) {
            header("Location: alimento.php?id=" . $idSolicitado);
            exit;
        }
        foreach (array_keys($datosAlimento) as $campo) {
            $datosAlimento[$campo] = $alimentoActual[$campo] ?? "";
        }
    }
} catch (PDOException $error) {
    error_log("Error al preparar el formulario de alimentos: " . $error->getMessage());
    http_response_code(500);
    $errorBaseDatos = true;
    $errores[] = "No se pudo cargar el formulario. Inténtalo más tarde.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && !$errorBaseDatos) {
    foreach (array_keys($datosAlimento) as $campo) {
        $datosAlimento[$campo] = isset($_POST[$campo]) && is_string($_POST[$campo])
            ? trim($_POST[$campo])
            : "";
    }

    $errores = validarDatosAlimento($datosAlimento, $categorias);
    $archivoSeleccionado = isset($_FILES["imagen"])
        && $_FILES["imagen"]["error"] !== UPLOAD_ERR_NO_FILE;
    $nombreImagenNueva = null;

    if ((!$modoEdicion || empty($alimentoActual["imagen"])) && !$archivoSeleccionado) {
        $errores[] = "Debes seleccionar una imagen para el alimento.";
    } elseif ($archivoSeleccionado && !$errores) {
        $nombreImagenNueva = guardarImagenAlimento($_FILES["imagen"]);
        if ($nombreImagenNueva === false) {
            $errores[] = "La imagen debe ser JPEG, PNG o WebP y no superar los 5 MB.";
        }
    }

    if (!$errores) {
        try {
            if ($modoEdicion) {
                $imagenFinal = $nombreImagenNueva !== null
                    ? $nombreImagenNueva
                    : $alimentoActual["imagen"];

                actualizarAlimentoPropio(
                    $pdo,
                    $idSolicitado,
                    $datosAlimento,
                    $usuarioId,
                    $imagenFinal
                );

                if ($nombreImagenNueva !== null) {
                    eliminarImagenAlimento($alimentoActual["imagen"]);
                }

                header("Location: alimento.php?id=" . $idSolicitado);
                exit;
            }

            $nuevoId = insertarAlimento(
                $pdo,
                $datosAlimento,
                $usuarioId,
                $nombreImagenNueva
            );

            header("Location: alimento.php?id=" . $nuevoId);
            exit;
        } catch (PDOException $error) {
            if ($nombreImagenNueva !== null) {
                eliminarImagenAlimento($nombreImagenNueva);
            }
            error_log("Error al guardar un alimento: " . $error->getMessage());
            $errores[] = "No se pudo guardar el alimento. Revisa los datos e inténtalo de nuevo.";
        }
    }
}

$accionFormulario = $modoEdicion
    ? "editar_alimento.php?id=" . $idSolicitado
    : "nuevo_alimento.php";
$imagenObligatoria = !$modoEdicion || empty($alimentoActual["imagen"]);

require __DIR__ . "/../vista/formulario_alimento.php";
