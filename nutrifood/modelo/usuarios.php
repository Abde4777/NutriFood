<?php
function buscarUsuarioPorIdentificador($pdo, $identificador)
{
    $consulta = $pdo->prepare(
        "SELECT id, nickname, email, password_hash, foto_usuario, admin, social_provider
         FROM usuarios
         WHERE nickname = :nickname OR email = :email
         LIMIT 1"
    );
    $consulta->execute([
        ":nickname" => $identificador,
        ":email" => $identificador,
    ]);

    return $consulta->fetch();
}

function buscarUsuarioExistente($pdo, $nickname, $email)
{
    $consulta = $pdo->prepare(
        "SELECT id, nickname, email
         FROM usuarios
         WHERE nickname = :nickname OR email = :email
         LIMIT 1"
    );
    $consulta->execute([
        ":nickname" => $nickname,
        ":email" => $email,
    ]);

    return $consulta->fetch();
}

function crearUsuario($pdo, $nickname, $email, $passwordHash)
{
    $consulta = $pdo->prepare(
        "INSERT INTO usuarios (nickname, email, password_hash)
         VALUES (:nickname, :email, :password_hash)"
    );
    $consulta->execute([
        ":nickname" => $nickname,
        ":email" => $email,
        ":password_hash" => $passwordHash,
    ]);

    return (int) $pdo->lastInsertId();
}

function buscarUsuarioPorRedSocial($pdo, $proveedor, $socialId)
{
    $consulta = $pdo->prepare(
        "SELECT id, nickname, email, foto_usuario, admin, social_provider
         FROM usuarios
         WHERE social_provider = :proveedor AND social_id = :social_id
         LIMIT 1"
    );
    $consulta->execute([
        ":proveedor" => $proveedor,
        ":social_id" => $socialId,
    ]);
    return $consulta->fetch();
}

function buscarUsuarioPorCorreo($pdo, $email)
{
    $consulta = $pdo->prepare(
        "SELECT id, nickname, email, foto_usuario, admin, social_id, social_provider
         FROM usuarios WHERE email = :email LIMIT 1"
    );
    $consulta->execute([":email" => $email]);
    return $consulta->fetch();
}

function vincularCuentaRedSocial($pdo, $usuarioId, $proveedor, $socialId)
{
    $consulta = $pdo->prepare(
        "UPDATE usuarios
         SET social_provider = :proveedor, social_id = :social_id
         WHERE id = :id AND social_provider IS NULL AND social_id IS NULL"
    );
    $consulta->execute([
        ":proveedor" => $proveedor,
        ":social_id" => $socialId,
        ":id" => $usuarioId,
    ]);
    return $consulta->rowCount() > 0;
}

function crearUsuarioSocial($pdo, $nickname, $email, $proveedor, $socialId)
{
    $consulta = $pdo->prepare(
        "INSERT INTO usuarios (nickname, email, password_hash, social_provider, social_id)
         VALUES (:nickname, :email, NULL, :proveedor, :social_id)"
    );
    $consulta->execute([
        ":nickname" => $nickname,
        ":email" => $email,
        ":proveedor" => $proveedor,
        ":social_id" => $socialId,
    ]);
    return (int) $pdo->lastInsertId();
}

function obtenerPerfilUsuario($pdo, $usuarioId)
{
    $consulta = $pdo->prepare(
        "SELECT id, nickname, fullname, email, password_hash, foto_usuario, social_provider
         FROM usuarios
         WHERE id = :id
         LIMIT 1"
    );
    $consulta->execute([":id" => $usuarioId]);

    return $consulta->fetch();
}

function usuarioPerfilYaExiste($pdo, $usuarioId, $nickname, $email)
{
    $consulta = $pdo->prepare(
        "SELECT id
         FROM usuarios
         WHERE id <> :id AND (nickname = :nickname OR email = :email)
         LIMIT 1"
    );
    $consulta->execute([
        ":id" => $usuarioId,
        ":nickname" => $nickname,
        ":email" => $email,
    ]);

    return $consulta->fetch() !== false;
}

function actualizarPerfilUsuario($pdo, $usuarioId, $nickname, $email, $fullname, $fotoUsuario, $passwordHash)
{
    $consulta = $pdo->prepare(
        "UPDATE usuarios
         SET nickname = :nickname,
             email = :email,
             fullname = :fullname,
             foto_usuario = :foto_usuario,
             password_hash = COALESCE(:password_hash, password_hash)
         WHERE id = :id"
    );
    $consulta->execute([
        ":nickname" => $nickname,
        ":email" => $email,
        ":fullname" => $fullname,
        ":foto_usuario" => $fotoUsuario,
        ":password_hash" => $passwordHash,
        ":id" => $usuarioId,
    ]);
}
function guardarTokenRecordar($pdo, $usuarioId, $hashToken, $fechaCaducidad)
{
    $consulta = $pdo->prepare(
        "UPDATE usuarios
         SET remember_me_token = :token,
             remember_me_expiry = :caducidad
         WHERE id = :id"
    );
    $consulta->execute([
        ":token" => $hashToken,
        ":caducidad" => $fechaCaducidad,
        ":id" => $usuarioId,
    ]);
}

function buscarUsuarioPorTokenRecordar($pdo, $hashToken)
{
    $consulta = $pdo->prepare(
        "SELECT id, nickname, foto_usuario, admin
         FROM usuarios
         WHERE remember_me_token = :token AND remember_me_expiry > NOW()
         LIMIT 1"
    );
    $consulta->execute([":token" => $hashToken]);
    return $consulta->fetch();
}

function borrarTokenRecordar($pdo, $usuarioId)
{
    $consulta = $pdo->prepare(
        "UPDATE usuarios
         SET remember_me_token = NULL, remember_me_expiry = NULL
         WHERE id = :id"
    );
    $consulta->execute([":id" => $usuarioId]);
}

function obtenerTodosLosUsuarios($pdo)
{
    $consulta = $pdo->query(
        "SELECT id, nickname, fullname, email, foto_usuario, admin FROM usuarios ORDER BY nickname"
    );
    return $consulta->fetchAll();
}

function asignarRolAdmin($pdo, $usuarioId, $adminActualId)
{
    $consulta = $pdo->prepare(
        "UPDATE usuarios SET admin = 1 WHERE id = :id AND id <> :admin_actual AND admin = 0"
    );
    $consulta->execute([":id" => $usuarioId, ":admin_actual" => $adminActualId]);
    return $consulta->rowCount() > 0;
}

function eliminarUsuarioNormal($pdo, $usuarioId, $adminActualId)
{
    $consulta = $pdo->prepare(
        "DELETE FROM usuarios WHERE id = :id AND id <> :admin_actual AND admin = 0"
    );
    $consulta->execute([":id" => $usuarioId, ":admin_actual" => $adminActualId]);
    return $consulta->rowCount() > 0;
}
