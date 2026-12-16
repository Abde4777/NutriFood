<?php
require_once __DIR__ . "/sesion.php";
iniciarSesionUsuario();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../modelo/usuarios.php";
require_once __DIR__ . "/perfil_imagen.php";

$usuarioId = (int) $_SESSION["usuario"]["id"];
$errores = [];
$mensajeExito = "";
$datosPerfil = ["nickname" => "", "email" => "", "fullname" => ""];
$usuarioPerfil = ["foto_usuario" => null, "password_hash" => null, "social_provider" => null];

try {
    require_once __DIR__ . "/../modelo/db.php";
    $usuarioPerfil = obtenerPerfilUsuario($pdo, $usuarioId);

    if (!$usuarioPerfil) {
        cerrarSesionUsuario();
        header("Location: login.php");
        exit;
    }

    $datosPerfil["nickname"] = $usuarioPerfil["nickname"];
    $datosPerfil["email"] = $usuarioPerfil["email"];
    $datosPerfil["fullname"] = $usuarioPerfil["fullname"] ?? "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $datosPerfil["nickname"] = isset($_POST["nickname"]) && is_string($_POST["nickname"])
            ? trim($_POST["nickname"])
            : "";
        $datosPerfil["email"] = isset($_POST["email"]) && is_string($_POST["email"])
            ? trim($_POST["email"])
            : "";
        $datosPerfil["fullname"] = isset($_POST["fullname"]) && is_string($_POST["fullname"])
            ? trim($_POST["fullname"])
            : "";
        $contrasenaActual = isset($_POST["contrasena_actual"]) && is_string($_POST["contrasena_actual"])
            ? $_POST["contrasena_actual"]
            : "";
        $contrasenaNueva = isset($_POST["contrasena_nueva"]) && is_string($_POST["contrasena_nueva"])
            ? $_POST["contrasena_nueva"]
            : "";
        $repetirContrasena = isset($_POST["repetir_contrasena"]) && is_string($_POST["repetir_contrasena"])
            ? $_POST["repetir_contrasena"]
            : "";

        if ($datosPerfil["nickname"] === "" || strlen($datosPerfil["nickname"]) > 50) {
            $errores[] = "El nickname es obligatorio y no puede superar los 50 caracteres.";
        }
        if (strlen($datosPerfil["fullname"]) > 120) {
            $errores[] = "El nombre completo no puede superar los 120 caracteres.";
        }
        if (strlen($datosPerfil["email"]) > 254
            || !filter_var($datosPerfil["email"], FILTER_VALIDATE_EMAIL)) {
            $errores[] = "Escribe un correo electrónico válido (máximo 254 caracteres).";
        }

        $cambiaContrasena = $contrasenaActual !== ""
            || $contrasenaNueva !== ""
            || $repetirContrasena !== "";
        if ($cambiaContrasena) {
            if ($usuarioPerfil["password_hash"] === null) {
                $errores[] = "Esta cuenta se creó con " . ucfirst($usuarioPerfil["social_provider"])
                    . " y no tiene una contraseña local.";
            } elseif (!password_verify($contrasenaActual, $usuarioPerfil["password_hash"])) {
                $errores[] = "La contraseña actual no es correcta.";
            }
            if (strlen($contrasenaNueva) < 8
                || !preg_match("/[A-Z]/", $contrasenaNueva)
                || !preg_match("/[a-z]/", $contrasenaNueva)
                || !preg_match("/[0-9]/", $contrasenaNueva)) {
                $errores[] = "La nueva contraseña debe tener 8 caracteres, una mayúscula, una minúscula y un número.";
            }
            if ($contrasenaNueva !== $repetirContrasena) {
                $errores[] = "Las contraseñas nuevas no coinciden.";
            }
        }

        if (!$errores && usuarioPerfilYaExiste($pdo, $usuarioId, $datosPerfil["nickname"], $datosPerfil["email"])) {
            $errores[] = "Ese nickname o correo ya está siendo utilizado por otra cuenta.";
        }

        $archivoSeleccionado = isset($_FILES["foto_usuario"])
            && $_FILES["foto_usuario"]["error"] !== UPLOAD_ERR_NO_FILE;
        $fotoNueva = null;
        if ($archivoSeleccionado && !$errores) {
            $fotoNueva = guardarFotoUsuario($_FILES["foto_usuario"]);
            if ($fotoNueva === false) {
                $errores[] = "La foto debe ser JPEG, PNG o WebP y no superar los 5 MB.";
            }
        }

        if (!$errores) {
            $fotoFinal = $fotoNueva !== null ? $fotoNueva : $usuarioPerfil["foto_usuario"];
            $hashNuevo = $cambiaContrasena
                ? password_hash($contrasenaNueva, PASSWORD_DEFAULT)
                : null;

            try {
                actualizarPerfilUsuario(
                    $pdo,
                    $usuarioId,
                    $datosPerfil["nickname"],
                    $datosPerfil["email"],
                    $datosPerfil["fullname"] !== "" ? $datosPerfil["fullname"] : null,
                    $fotoFinal,
                    $hashNuevo
                );

                if ($fotoNueva !== null) {
                    eliminarFotoUsuario($usuarioPerfil["foto_usuario"]);
                }

                $_SESSION["usuario"]["nickname"] = $datosPerfil["nickname"];
                $_SESSION["usuario"]["foto_usuario"] = $fotoFinal;
                $usuarioPerfil["foto_usuario"] = $fotoFinal;
                $usuarioPerfil["nickname"] = $datosPerfil["nickname"];
                $usuarioPerfil["email"] = $datosPerfil["email"];
                $usuarioPerfil["fullname"] = $datosPerfil["fullname"];
                $mensajeExito = "Tu perfil se ha actualizado correctamente.";
            } catch (PDOException $error) {
                if ($fotoNueva !== null) {
                    eliminarFotoUsuario($fotoNueva);
                }
                throw $error;
            }
        }
    }
} catch (PDOException $error) {
    error_log("Error al actualizar el perfil en NutriFood: " . $error->getMessage());
    http_response_code(500);
    $errores[] = "No se pudo actualizar el perfil. Inténtalo más tarde.";
}

require __DIR__ . "/../vista/perfil.php";
