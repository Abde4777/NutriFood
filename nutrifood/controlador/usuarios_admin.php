<?php
require_once __DIR__ . "/sesion.php";
iniciarSesionUsuario();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}
if ((int) $_SESSION["usuario"]["admin"] !== 1) {
    http_response_code(403);
    require __DIR__ . "/../errores/403.php";
    exit;
}

require_once __DIR__ . "/../modelo/usuarios.php";
$mensajeUsuarios = isset($_SESSION["mensaje_usuarios"]) ? $_SESSION["mensaje_usuarios"] : "";
unset($_SESSION["mensaje_usuarios"]);
$errorUsuarios = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuarioId = isset($_POST["usuario_id"]) && is_string($_POST["usuario_id"])
        ? filter_var($_POST["usuario_id"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])
        : false;
    $accion = isset($_POST["accion"]) && is_string($_POST["accion"]) ? $_POST["accion"] : "";

    if ($usuarioId === false || $usuarioId === (int) $_SESSION["usuario"]["id"]) {
        $errorUsuarios = "No puedes realizar esa acción sobre tu propia cuenta.";
    } elseif (!in_array($accion, ["hacer_admin", "eliminar"], true)) {
        $errorUsuarios = "La acción solicitada no es válida.";
    } else {
        try {
            require_once __DIR__ . "/../modelo/db.php";
            if ($accion === "hacer_admin") {
                $hecho = asignarRolAdmin($pdo, $usuarioId, (int) $_SESSION["usuario"]["id"]);
                $_SESSION["mensaje_usuarios"] = $hecho
                    ? "El usuario ahora es admin. Debe volver a iniciar sesión para ver esta sección."
                    : "No se pudo asignar el rol. Comprueba que aún sea un usuario normal.";
            } else {
                $hecho = eliminarUsuarioNormal($pdo, $usuarioId, (int) $_SESSION["usuario"]["id"]);
                $_SESSION["mensaje_usuarios"] = $hecho
                    ? "Usuario eliminado. Sus alimentos siguen publicados sin propietario."
                    : "No se pudo eliminar. Solo se pueden borrar usuarios normales.";
            }
            header("Location: usuarios.php");
            exit;
        } catch (PDOException $error) {
            error_log("Error al gestionar usuarios: " . $error->getMessage());
            $errorUsuarios = "No se pudo completar la acción. Inténtalo más tarde.";
        }
    }
}

$usuarios = [];
try {
    require_once __DIR__ . "/../modelo/db.php";
    $usuarios = obtenerTodosLosUsuarios($pdo);
} catch (PDOException $error) {
    error_log("Error al listar usuarios: " . $error->getMessage());
    http_response_code(500);
    $errorUsuarios = "No se pudo cargar la lista de usuarios.";
}

require __DIR__ . "/../vista/usuarios_admin.php";
