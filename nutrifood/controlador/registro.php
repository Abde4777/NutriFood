<?php
require_once __DIR__ . "/sesion.php";
require_once __DIR__ . "/../modelo/usuarios.php";
iniciarSesionUsuario();

if (isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}

$errores = [];
$datosFormulario = ["nickname" => "", "email" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $datosFormulario["nickname"] = isset($_POST["nickname"]) && is_string($_POST["nickname"])
        ? trim($_POST["nickname"])
        : "";
    $datosFormulario["email"] = isset($_POST["email"]) && is_string($_POST["email"])
        ? trim($_POST["email"])
        : "";
    $contrasena = isset($_POST["contrasena"]) && is_string($_POST["contrasena"])
        ? $_POST["contrasena"]
        : "";
    $repetirContrasena = isset($_POST["repetir_contrasena"]) && is_string($_POST["repetir_contrasena"])
        ? $_POST["repetir_contrasena"]
        : "";

    if ($datosFormulario["nickname"] === "" || strlen($datosFormulario["nickname"]) > 50) {
        $errores[] = "El nickname es obligatorio y no puede superar los 50 caracteres.";
    }
    if (strlen($datosFormulario["email"]) > 254
        || !filter_var($datosFormulario["email"], FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Escribe un correo electrónico válido (máximo 254 caracteres).";
    }
    if (strlen($contrasena) < 8
        || !preg_match("/[A-Z]/", $contrasena)
        || !preg_match("/[a-z]/", $contrasena)
        || !preg_match("/[0-9]/", $contrasena)) {
        $errores[] = "La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número.";
    }
    if ($contrasena !== $repetirContrasena) {
        $errores[] = "Las contraseñas no coinciden.";
    }

    if (!$errores) {
        try {
            require_once __DIR__ . "/../modelo/db.php";
            $usuarioExistente = buscarUsuarioExistente(
                $pdo,
                $datosFormulario["nickname"],
                $datosFormulario["email"]
            );

            if ($usuarioExistente) {
                $errores[] = "Ese nickname o correo electrónico ya está registrado.";
            } else {
                $passwordHash = password_hash($contrasena, PASSWORD_DEFAULT);
                crearUsuario(
                    $pdo,
                    $datosFormulario["nickname"],
                    $datosFormulario["email"],
                    $passwordHash
                );

                $_SESSION["mensaje_exito"] = "Cuenta creada. Ya puedes iniciar sesión.";
                header("Location: login.php");
                exit;
            }
        } catch (PDOException $error) {
            error_log("Error al registrar un usuario en NutriFood: " . $error->getMessage());
            $errores[] = "No se pudo crear la cuenta. Inténtalo de nuevo más tarde.";
        }
    }
}

require __DIR__ . "/../vista/registro.php";
