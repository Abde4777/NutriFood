<?php
function buscarUsuarioPorIdentificador($pdo, $identificador)
{
    $consulta = $pdo->prepare(
        "SELECT id, nickname, email, password_hash, foto_usuario, admin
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

function obtenerPerfilUsuario($pdo, $usuarioId)
{
    $consulta = $pdo->prepare(
        "SELECT id, nickname, email, password_hash, foto_usuario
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

function actualizarPerfilUsuario($pdo, $usuarioId, $nickname, $email, $fotoUsuario, $passwordHash)
{
    $consulta = $pdo->prepare(
        "UPDATE usuarios
         SET nickname = :nickname,
             email = :email,
             foto_usuario = :foto_usuario,
             password_hash = COALESCE(:password_hash, password_hash)
         WHERE id = :id"
    );
    $consulta->execute([
        ":nickname" => $nickname,
        ":email" => $email,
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
        "SELECT id, nickname, email, foto_usuario, admin FROM usuarios ORDER BY nickname"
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
