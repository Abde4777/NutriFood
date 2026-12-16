<?php
require_once __DIR__ . "/sesion.php";
require_once __DIR__ . "/../modelo/usuarios.php";
require_once __DIR__ . "/recaptcha.php";
iniciarSesionUsuario();

if (isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}

$identificador = "";
$recordarme = false;
$errorLogin = "";
$errorCaptcha = "";
$errorSocial = isset($_SESSION["error_social"]) ? $_SESSION["error_social"] : "";
unset($_SESSION["error_social"]);
$mensajeExito = isset($_SESSION["mensaje_exito"]) ? $_SESSION["mensaje_exito"] : "";
unset($_SESSION["mensaje_exito"]);

$intentosFallidos = isset($_SESSION["loginTries"]) ? (int) $_SESSION["loginTries"] : 0;
$mostrarCaptcha = $intentosFallidos >= 3;
$captchaConfigurado = defined("RECAPTCHA_SITE_KEY")
    && RECAPTCHA_SITE_KEY !== ""
    && defined("RECAPTCHA_SECRET_KEY")
    && RECAPTCHA_SECRET_KEY !== "";
if ($mostrarCaptcha && !$captchaConfigurado) {
    $errorCaptcha = "Faltan las claves de reCAPTCHA. Complétalas en config/.env.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $identificador = isset($_POST["identificador"]) && is_string($_POST["identificador"])
        ? trim($_POST["identificador"])
        : "";
    $contrasena = isset($_POST["contrasena"]) && is_string($_POST["contrasena"])
        ? $_POST["contrasena"]
        : "";
    $recordarme = isset($_POST["recordarme"]);

    if ($mostrarCaptcha && !$captchaConfigurado) {
        $errorCaptcha = "Faltan las claves de reCAPTCHA. Complétalas en config/.env.";
    } elseif ($mostrarCaptcha && !verificarRecaptcha(
        $_POST["g-recaptcha-response"] ?? "",
        RECAPTCHA_SECRET_KEY
    )) {
        $errorCaptcha = "Confirma el reCAPTCHA antes de iniciar sesión.";
    } elseif ($identificador === "" || $contrasena === "") {
        $errorLogin = "Escribe tu usuario o correo y tu contraseña.";
    } else {
        try {
            require_once __DIR__ . "/../modelo/db.php";
            $usuario = buscarUsuarioPorIdentificador($pdo, $identificador);

            if ($usuario && !empty($usuario["social_provider"])) {
                $errorLogin = "Esta cuenta usa " . ucfirst($usuario["social_provider"])
                    . ". Continúa con ese proveedor.";
            } elseif ($usuario && $usuario["password_hash"] !== null
                && password_verify($contrasena, $usuario["password_hash"])) {
                $usuarioId = (int) $usuario["id"];

                if ($recordarme) {
                    // El navegador recibe el token y la base de datos conserva solo su hash.
                    $token = bin2hex(random_bytes(32));
                    $caduca = time() + (30 * 24 * 60 * 60);
                    guardarTokenRecordar(
                        $pdo,
                        $usuarioId,
                        hash("sha256", $token),
                        date("Y-m-d H:i:s", $caduca)
                    );
                    establecerCookieRecordarme($token, $caduca);
                } else {
                    borrarTokenRecordar($pdo, $usuarioId);
                    borrarCookieRecordarme();
                }

                session_regenerate_id(true);
                unset($_SESSION["loginTries"]);
                $_SESSION["usuario"] = [
                    "id" => $usuarioId,
                    "nickname" => $usuario["nickname"],
                    "foto_usuario" => $usuario["foto_usuario"],
                    "admin" => (int) $usuario["admin"],
                ];
                header("Location: index.php");
                exit;
            } elseif (!$usuario || $usuario["password_hash"] === null
                || !password_verify($contrasena, $usuario["password_hash"])) {
                $_SESSION["loginTries"] = $intentosFallidos + 1;
                $mostrarCaptcha = $_SESSION["loginTries"] >= 3;
                $errorLogin = "El usuario/correo o la contraseña no son correctos.";
            }
        } catch (PDOException $error) {
            error_log("Error al iniciar sesión en NutriFood: " . $error->getMessage());
            $errorLogin = "No se pudo iniciar sesión. Inténtalo de nuevo más tarde.";
        }
    }
}

require __DIR__ . "/../vista/login.php";
