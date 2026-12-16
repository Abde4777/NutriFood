<?php
function validarDatosAlimento($datos, $categorias)
{
    $errores = [];

    $camposObligatorios = [
        "nombre" => "El nombre",
        "descripcion" => "La descripción",
        "ingredientes" => "Los ingredientes",
    ];

    foreach ($camposObligatorios as $campo => $nombreCampo) {
        if (trim($datos[$campo]) === "") {
            $errores[] = $nombreCampo . " es obligatorio.";
        }
    }

    if (strlen($datos["nombre"]) > 150) {
        $errores[] = "El nombre no puede superar los 150 caracteres.";
    }

    $categoriaSeleccionada = filter_var(
        $datos["categoria_id"],
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );
    $categoriaValida = false;
    if ($categoriaSeleccionada !== false) {
        foreach ($categorias as $categoria) {
            if ((int) $categoria["id"] === $categoriaSeleccionada) {
                $categoriaValida = true;
                break;
            }
        }
    }
    if (!$categoriaValida) {
        $errores[] = "Selecciona una categoría válida.";
    }

    $camposNumericos = [
        "kcal" => "Las kilocalorías",
        "grasas" => "Las grasas",
        "grasas_saturadas" => "Las grasas saturadas",
        "hidratos" => "Los hidratos",
        "azucares" => "Los azúcares",
        "fibra" => "La fibra",
        "proteinas" => "Las proteínas",
        "sal" => "La sal",
    ];

    foreach ($camposNumericos as $campo => $nombreCampo) {
        if ($datos[$campo] === ""
            || !is_numeric($datos[$campo])
            || (float) $datos[$campo] < 0
            || (float) $datos[$campo] > 99999.99) {
            $errores[] = $nombreCampo . " deben ser un número entre 0 y 99999,99.";
        }
    }

    return $errores;
}

function guardarImagenAlimento($archivo)
{
    if (!isset($archivo["error"]) || $archivo["error"] !== UPLOAD_ERR_OK) {
        return false;
    }

    if ($archivo["size"] > 5 * 1024 * 1024) {
        return false;
    }

    $informacionImagen = getimagesize($archivo["tmp_name"]);
    if ($informacionImagen === false) {
        return false;
    }

    $extensionesPermitidas = [
        IMAGETYPE_JPEG => "jpg",
        IMAGETYPE_PNG => "png",
        IMAGETYPE_WEBP => "webp",
    ];

    if (!isset($extensionesPermitidas[$informacionImagen[2]])) {
        return false;
    }

    $nombreImagen = uniqid("alimento_", true) . "." . $extensionesPermitidas[$informacionImagen[2]];
    $rutaImagen = __DIR__ . "/../images/Alimentos/" . $nombreImagen;

    if (!move_uploaded_file($archivo["tmp_name"], $rutaImagen)) {
        return false;
    }

    return $nombreImagen;
}

function eliminarImagenAlimento($nombreImagen)
{
    // Solo borramos archivos subidos por esta función, nunca las imágenes iniciales.
    if (!is_string($nombreImagen) || strpos($nombreImagen, "alimento_") !== 0) {
        return;
    }

    $rutaImagen = __DIR__ . "/../images/Alimentos/" . basename($nombreImagen);
    if (is_file($rutaImagen)) {
        unlink($rutaImagen);
    }
}
