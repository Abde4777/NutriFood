<?php
require_once __DIR__ . "/../config/env.php";

function rutaCookieRecordarme()
{
    if (defined("BASE_PATH") && BASE_PATH !== "") {
        return rtrim(BASE_PATH, "/") . "/";
    }
    return "/";
}

function borrarCookieRecordarme()
{
    $conexionSegura = isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";
    setcookie("nutrifood_recordar", "", [
        "expires" => time() - 3600,
        "path" => rutaCookieRecordarme(),
        "secure" => $conexionSegura,
        "httponly" => true,
        "samesite" => "Lax",
    ]);
    unset($_COOKIE["nutrifood_recordar"]);
}

function establecerCookieRecordarme($token, $caduca)
{
    $conexionSegura = isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";
    setcookie("nutrifood_recordar", $token, [
        "expires" => $caduca,
        "path" => rutaCookieRecordarme(),
        "secure" => $conexionSegura,
        "httponly" => true,
        "samesite" => "Lax",
    ]);
}

function iniciarSesionUsuario()
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $duracionSesion = 40 * 60;
    $conexionSegura = isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";
    ini_set("session.gc_maxlifetime", (string) $duracionSesion);
    ini_set("session.use_strict_mode", "1");
    ini_set("session.use_only_cookies", "1");
    session_set_cookie_params([
        "lifetime" => $duracionSesion,
        "path" => "/",
        "secure" => $conexionSegura,
        "httponly" => true,
        "samesite" => "Lax",
    ]);
    session_start();

    // Recupera la sesión si la cookie persistente sigue siendo válida.
    if (!isset($_SESSION["usuario"]) && isset($_COOKIE["nutrifood_recordar"])) {
        $token = $_COOKIE["nutrifood_recordar"];
        if (is_string($token) && preg_match("/^[a-f0-9]{64}$/", $token)) {
            try {
                require_once __DIR__ . "/../modelo/usuarios.php";
                require_once __DIR__ . "/../modelo/db.php";
                $usuario = buscarUsuarioPorTokenRecordar($pdo, hash("sha256", $token));
                if ($usuario) {
                    $_SESSION["usuario"] = [
                        "id" => (int) $usuario["id"],
                        "nickname" => $usuario["nickname"],
                        "foto_usuario" => $usuario["foto_usuario"],
                        "admin" => (int) $usuario["admin"],
                    ];
                } else {
                    borrarCookieRecordarme();
                }
            } catch (PDOException $error) {
                error_log("Error al recuperar la sesión recordada: " . $error->getMessage());
            }
        } else {
            borrarCookieRecordarme();
        }
    }
}

function cerrarSesionUsuario()
{
    $_SESSION = [];
    $conexionSegura = isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";
    if (ini_get("session.use_cookies")) {
        setcookie(session_name(), "", [
            "expires" => time() - 42000,
            "path" => "/",
            "secure" => $conexionSegura,
            "httponly" => true,
            "samesite" => "Lax",
        ]);
    }
    borrarCookieRecordarme();
    session_destroy();
}
