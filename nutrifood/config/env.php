<?php
// Carga los valores guardados en config/.env.
$rutaEnv = __DIR__ . "/.env";

if (!file_exists($rutaEnv)) {
    die("Falta el archivo config/.env. Cópialo desde config/.env.example y complétalo.");
}

$variables = parse_ini_file($rutaEnv, false, INI_SCANNER_RAW);
if ($variables === false) {
    die("No se pudo leer el archivo config/.env.");
}

// Convertimos BASE_PATH en una constante para usarla en el proyecto.
if (isset($variables["BASE_PATH"])) {
    define("BASE_PATH", rtrim($variables["BASE_PATH"], "/"));
}

// Las claves de reCAPTCHA estarán disponibles cuando integremos esa función.
if (isset($variables["RECAPTCHA_SITE_KEY"])) {
    define("RECAPTCHA_SITE_KEY", $variables["RECAPTCHA_SITE_KEY"]);
}
if (isset($variables["RECAPTCHA_SECRET_KEY"])) {
    define("RECAPTCHA_SECRET_KEY", $variables["RECAPTCHA_SECRET_KEY"]);
}

if (isset($variables["GITHUB_CLIENT_ID"])) {
    define("GITHUB_CLIENT_ID", $variables["GITHUB_CLIENT_ID"]);
}
if (isset($variables["GITHUB_CLIENT_SECRET"])) {
    define("GITHUB_CLIENT_SECRET", $variables["GITHUB_CLIENT_SECRET"]);
}

if (isset($variables["GITHUB_CALLBACK_URL"])) {
    define("GITHUB_CALLBACK_URL", $variables["GITHUB_CALLBACK_URL"]);
}
