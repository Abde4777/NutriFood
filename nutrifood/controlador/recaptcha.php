<?php
function verificarRecaptcha($respuesta, $claveSecreta)
{
    if (!is_string($respuesta) || trim($respuesta) === "") {
        return false;
    }

    $opciones = [
        "http" => [
            "method" => "POST",
            "header" => "Content-Type: application/x-www-form-urlencoded\r\n",
            "content" => http_build_query([
                "secret" => $claveSecreta,
                "response" => $respuesta,
            ]),
            "timeout" => 5,
        ],
    ];

    $contexto = stream_context_create($opciones);
    $respuestaGoogle = @file_get_contents(
        "https://www.google.com/recaptcha/api/siteverify",
        false,
        $contexto
    );

    if ($respuestaGoogle === false) {
        return false;
    }

    $resultado = json_decode($respuestaGoogle, true);

    return isset($resultado["success"]) && $resultado["success"] === true;
}