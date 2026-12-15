<?php
require_once __DIR__ . "/../sesion.php";
require_once __DIR__ . "/../../modelo/usuarios.php";
require_once __DIR__ . "/../../modelo/configuracion.php";
iniciarSesionUsuario();

if (isset($_SESSION["usuario"])) {
    header("Location: ../../index.php");
    exit;
}

$clientId = $_ENV["GITHUB_CLIENT_ID"] ?? "";
$clientSecret = $_ENV["GITHUB_CLIENT_SECRET"] ?? "";
$callback = $_ENV["GITHUB_CALLBACK_URL"] ?? "";

if ($clientId === "" || $clientSecret === "" || $callback === "") {
    $_SESSION["mensaje_login"] = "GitHub todavía no está configurado. Revisa las variables del archivo .env.";
    header("Location: ../../login.php");
    exit;
}

try {
    require_once __DIR__ . "/../../modelo/db.php";

    $github = new \Hybridauth\Provider\GitHub([
        "callback" => $callback,
        "keys" => [
            "id" => $clientId,
            "secret" => $clientSecret,
        ],
        "scope" => "user:email",
    ]);

    $github->authenticate();
    $perfil = $github->getUserProfile();
    $identificadorSocial = (string) $perfil->identifier;
    $email = isset($perfil->email) ? strtolower(trim($perfil->email)) : "";

    if ($identificadorSocial === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException("GitHub no ha facilitado un correo válido.");
    }

    $usuario = buscarUsuarioPorCuentaSocial($pdo, "github", $identificadorSocial);

    if (!$usuario) {
        $usuario = buscarUsuarioPorCorreo($pdo, $email);

        if ($usuario) {
            if ($usuario["social_provider"] === "github") {
                $_SESSION["mensaje_login"] = "Ese correo ya está asociado a otra cuenta de GitHub. Usa la cuenta original.";
            } elseif ($usuario["social_provider"] !== null) {
                $_SESSION["mensaje_login"] = "Ese correo ya está asociado a " . $usuario["social_provider"] . ". Inicia sesión con ese proveedor.";
            } else {
                $_SESSION["mensaje_login"] = "Ese correo ya tiene una cuenta. Inicia sesión con tu usuario y contraseña.";
            }
            header("Location: ../../login.php");
            exit;
        }

        $nickname = isset($perfil->data["login"]) ? $perfil->data["login"] : $perfil->displayName;
        if (!is_string($nickname) || trim($nickname) === "") {
            $nickname = "github" . $identificadorSocial;
        }

        $idUsuario = crearUsuarioSocial($pdo, $nickname, $email, "github", $identificadorSocial);
        $usuario = [
            "id" => $idUsuario,
            "nickname" => $nickname,
        ];
        // Recuperamos el nickname final, que puede llevar un número si ya existía.
        $usuario = buscarUsuarioPorCuentaSocial($pdo, "github", $identificadorSocial);
    }

    session_regenerate_id(true);
    $_SESSION["usuario"] = [
        "id" => (int) $usuario["id"],
        "nickname" => $usuario["nickname"],
    ];

    header("Location: ../../index.php");
    exit;
} catch (Throwable $error) {
    error_log("Error al iniciar sesión con GitHub: " . $error->getMessage());
    $_SESSION["mensaje_login"] = "No se pudo iniciar sesión con GitHub. Comprueba la configuración e inténtalo de nuevo.";
    header("Location: ../../login.php");
    exit;
}
