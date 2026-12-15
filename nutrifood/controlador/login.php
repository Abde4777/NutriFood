<?php
require_once __DIR__ . "/sesion.php";
require_once __DIR__ . "/../modelo/usuarios.php";
iniciarSesionUsuario();

if (isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}

$identificador = "";
$errorLogin = "";
$mensajeLogin = isset($_SESSION["mensaje_login"]) ? $_SESSION["mensaje_login"] : "";
unset($_SESSION["mensaje_login"]);
$mensajeExito = isset($_SESSION["mensaje_exito"]) ? $_SESSION["mensaje_exito"] : "";
unset($_SESSION["mensaje_exito"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $identificador = isset($_POST["identificador"]) && is_string($_POST["identificador"])
        ? trim($_POST["identificador"])
        : "";
    $contrasena = isset($_POST["contrasena"]) && is_string($_POST["contrasena"])
        ? $_POST["contrasena"]
        : "";

    if ($identificador === "" || $contrasena === "") {
        $errorLogin = "Escribe tu usuario o correo y tu contraseña.";
    } else {
        try {
            require_once __DIR__ . "/../modelo/db.php";
            $usuario = buscarUsuarioPorIdentificador($pdo, $identificador);

            if ($usuario && $usuario["social_provider"] !== null) {
                $proveedor = $usuario["social_provider"] === "github" ? "GitHub" : $usuario["social_provider"];
                $errorLogin = "Esta cuenta se creó con " . $proveedor . ". Inicia sesión con ese proveedor.";
            } elseif ($usuario && $usuario["password_hash"] !== null
                && password_verify($contrasena, $usuario["password_hash"])) {
                session_regenerate_id(true);
                $_SESSION["usuario"] = [
                    "id" => (int) $usuario["id"],
                    "nickname" => $usuario["nickname"],
                ];

                header("Location: index.php");
                exit;
            } else {
                $errorLogin = "El usuario/correo o la contraseña no son correctos.";
            }
        } catch (PDOException $error) {
            error_log("Error al iniciar sesión en NutriFood: " . $error->getMessage());
            $errorLogin = "No se pudo iniciar sesión. Inténtalo de nuevo más tarde.";
        }
    }
}

require __DIR__ . "/../vista/login.php";
