<?php
require_once __DIR__ . "/sesion.php";
require_once __DIR__ . "/../modelo/usuarios.php";
require_once __DIR__ . "/../config/env.php";
require_once __DIR__ . "/../vendor/autoload.php";

iniciarSesionUsuario();

if (isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}

if (!defined("GITHUB_CLIENT_ID") || GITHUB_CLIENT_ID === ""
    || !defined("GITHUB_CLIENT_SECRET") || GITHUB_CLIENT_SECRET === ""
    || !defined("GITHUB_CALLBACK_URL") || GITHUB_CALLBACK_URL === ""
) {
    $_SESSION["error_social"] = "Faltan las credenciales de GitHub en config/.env.";
    header("Location: login.php");
    exit;
}

$urlCallback = GITHUB_CALLBACK_URL;
$configuracionGithub = [
    "callback" => $urlCallback,
    "keys" => [
        "id" => GITHUB_CLIENT_ID,
        "secret" => GITHUB_CLIENT_SECRET,
    ],
];

try {
    $github = new Hybridauth\Provider\GitHub($configuracionGithub);
    $github->authenticate();
    $perfilGithub = $github->getUserProfile();

    $socialId = (string) $perfilGithub->identifier;
    $email = "";
    $correosGithub = $github->apiRequest("user/emails");
    foreach ($correosGithub as $correoGithub) {
        if (!empty($correoGithub->primary) && !empty($correoGithub->verified)) {
            $email = trim($correoGithub->email);
            break;
        }
    }

    if ($socialId === "" || $email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException("GitHub no ha proporcionado un correo verificado.");
    }

    require_once __DIR__ . "/../modelo/db.php";
    $usuario = buscarUsuarioPorRedSocial($pdo, "github", $socialId);

    if (!$usuario) {
        $usuario = buscarUsuarioPorCorreo($pdo, $email);

        if ($usuario) {
            if (!empty($usuario["social_provider"])) {
                throw new RuntimeException(
                    "Este correo ya está vinculado con " . ucfirst($usuario["social_provider"]) . "."
                );
            }

            if (!vincularCuentaRedSocial($pdo, (int) $usuario["id"], "github", $socialId)) {
                throw new RuntimeException("No se pudo vincular la cuenta. Inténtalo otra vez.");
            }
        } else {
            $nickname = trim((string) $perfilGithub->displayName);
            if ($nickname === "") {
                $nickname = "github_" . $socialId;
            }
            $nickname = substr($nickname, 0, 50);

            if (buscarUsuarioExistente($pdo, $nickname, $email)) {
                $sufijo = "_" . substr($socialId, 0, 8);
                $nickname = substr($nickname, 0, 50 - strlen($sufijo)) . $sufijo;
            }

            $usuarioId = crearUsuarioSocial($pdo, $nickname, $email, "github", $socialId);
            $usuario = [
                "id" => $usuarioId,
                "nickname" => $nickname,
                "email" => $email,
                "foto_usuario" => null,
                "admin" => 0,
            ];
        }
    }

    session_regenerate_id(true);
    unset($_SESSION["loginTries"]);
    $_SESSION["usuario"] = [
        "id" => (int) $usuario["id"],
        "nickname" => $usuario["nickname"],
        "foto_usuario" => $usuario["foto_usuario"],
        "admin" => (int) $usuario["admin"],
    ];

    header("Location: index.php");
    exit;
} catch (RuntimeException $error) {
    error_log("Error al vincular cuenta de GitHub: " . $error->getMessage());
    $_SESSION["error_social"] = $error->getMessage();
    header("Location: login.php");
    exit;
} catch (Throwable $error) {
    error_log("Error al iniciar sesión con GitHub: " . $error->getMessage());
    $_SESSION["error_social"] = "No se pudo iniciar sesión con GitHub. Comprueba la configuración e inténtalo otra vez.";
    header("Location: login.php");
    exit;
}
