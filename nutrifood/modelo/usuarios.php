<?php
function buscarUsuarioPorIdentificador($pdo, $identificador)
{
    $consulta = $pdo->prepare(
        "SELECT id, nickname, email, password_hash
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
