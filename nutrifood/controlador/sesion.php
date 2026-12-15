<?php
function iniciarSesionUsuario()
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    // 40 minutos expresados en segundos.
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

    session_destroy();
}
