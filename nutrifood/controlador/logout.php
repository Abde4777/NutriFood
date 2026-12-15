<?php
require_once __DIR__ . "/sesion.php";
require_once __DIR__ . "/../modelo/configuracion.php";
iniciarSesionUsuario();

// Limpiamos también el token que HybridAuth guarda en la sesión PHP.
$clientId = $_ENV["GITHUB_CLIENT_ID"] ?? "";
$clientSecret = $_ENV["GITHUB_CLIENT_SECRET"] ?? "";
$callback = $_ENV["GITHUB_CALLBACK_URL"] ?? "";
if ($clientId !== "" && $clientSecret !== "" && $callback !== "") {
    $github = new \Hybridauth\Provider\GitHub([
        "callback" => $callback,
        "keys" => ["id" => $clientId, "secret" => $clientSecret],
        "scope" => "user:email",
    ]);
    $github->disconnect();
}

cerrarSesionUsuario();

header("Location: index.php");
exit;
