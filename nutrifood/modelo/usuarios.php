<?php
function buscarUsuarioPorIdentificador($pdo, $identificador)
{
    $consulta = $pdo->prepare(
        "SELECT id, nickname, email, password_hash, social_provider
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

function buscarUsuarioPorCuentaSocial($pdo, $proveedor, $identificadorSocial)
{
    $consulta = $pdo->prepare(
        "SELECT id, nickname, email, social_provider, social_id
         FROM usuarios
         WHERE social_provider = :proveedor AND social_id = :identificador_social
         LIMIT 1"
    );
    $consulta->execute([
        ":proveedor" => $proveedor,
        ":identificador_social" => $identificadorSocial,
    ]);

    return $consulta->fetch();
}

function buscarUsuarioPorCorreo($pdo, $email)
{
    $consulta = $pdo->prepare(
        "SELECT id, nickname, email, social_provider, social_id
         FROM usuarios
         WHERE email = :email
         LIMIT 1"
    );
    $consulta->execute([":email" => $email]);

    return $consulta->fetch();
}

function crearUsuarioSocial($pdo, $nickname, $email, $proveedor, $identificadorSocial)
{
    $nicknameBase = preg_replace("/[^a-zA-Z0-9_-]/", "", $nickname);
    if ($nicknameBase === "") {
        $nicknameBase = "github";
    }
    $nicknameBase = substr($nicknameBase, 0, 40);
    $nicknameDisponible = $nicknameBase;
    $numero = 1;

    while (true) {
        $comprobar = $pdo->prepare("SELECT id FROM usuarios WHERE nickname = :nickname LIMIT 1");
        $comprobar->execute([":nickname" => $nicknameDisponible]);
        if (!$comprobar->fetch()) {
            break;
        }
        $nicknameDisponible = $nicknameBase . $numero;
        $numero++;
    }

    $consulta = $pdo->prepare(
        "INSERT INTO usuarios (nickname, email, password_hash, social_provider, social_id)
         VALUES (:nickname, :email, NULL, :proveedor, :identificador_social)"
    );
    $consulta->execute([
        ":nickname" => $nicknameDisponible,
        ":email" => $email,
        ":proveedor" => $proveedor,
        ":identificador_social" => $identificadorSocial,
    ]);

    return (int) $pdo->lastInsertId();
}
