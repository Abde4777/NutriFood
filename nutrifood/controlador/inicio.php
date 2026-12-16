<?php
require_once __DIR__ . "/sesion.php";
iniciarSesionUsuario();
$usuarioActual = isset($_SESSION["usuario"]) ? $_SESSION["usuario"] : null;

require_once __DIR__ . "/../modelo/alimentos.php";

$busqueda = isset($_GET["buscar"]) && is_string($_GET["buscar"])
    ? trim($_GET["buscar"])
    : "";
$guardarBusqueda = isset($_GET["guardar_busqueda"])
    && is_string($_GET["guardar_busqueda"])
    && $_GET["guardar_busqueda"] === "1";
$categoriaElegida = isset($_GET["categoria"]) && is_string($_GET["categoria"])
    ? trim($_GET["categoria"])
    : "";

$opcionesOrden = [
    "fecha_desc" => "Fecha de inserción: más reciente",
    "fecha_asc" => "Fecha de inserción: más antigua",
    "nombre_asc" => "Nombre: A-Z",
    "nombre_desc" => "Nombre: Z-A",
];
$ordenElegido = isset($_GET["orden"]) && is_string($_GET["orden"])
    ? $_GET["orden"]
    : "fecha_desc";
if (!array_key_exists($ordenElegido, $opcionesOrden)) {
    $ordenElegido = "fecha_desc";
}
$opcionesPorPagina = [5, 10, 15, 20];
$porPagina = 5;
$porPaginaGuardado = isset($_COOKIE["alimentos_por_pagina"])
    && is_string($_COOKIE["alimentos_por_pagina"])
    ? filter_var($_COOKIE["alimentos_por_pagina"], FILTER_VALIDATE_INT)
    : false;
if ($porPaginaGuardado !== false && in_array($porPaginaGuardado, $opcionesPorPagina, true)) {
    $porPagina = $porPaginaGuardado;
}

$porPaginaSolicitado = isset($_GET["por_pagina"]) && is_string($_GET["por_pagina"])
    ? filter_var($_GET["por_pagina"], FILTER_VALIDATE_INT)
    : false;
if ($porPaginaSolicitado !== false && in_array($porPaginaSolicitado, $opcionesPorPagina, true)) {
    $porPagina = $porPaginaSolicitado;

    // Recordamos esta preferencia durante 30 días.
    $conexionSegura = isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";
    setcookie("alimentos_por_pagina", (string) $porPagina, [
        "expires" => time() + (30 * 24 * 60 * 60),
        "path" => "/",
        "secure" => $conexionSegura,
        "httponly" => true,
        "samesite" => "Lax",
    ]);
}

$paginaSolicitada = isset($_GET["pagina"]) && is_string($_GET["pagina"])
    ? filter_var($_GET["pagina"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])
    : 1;
$pagina = $paginaSolicitada === false ? 1 : $paginaSolicitada;

$categorias = [];
$alimentos = [];
$totalAlimentos = 0;
$totalPaginas = 0;
$errorBaseDatos = false;

try {
    require_once __DIR__ . "/../modelo/db.php";
    // Solo guardamos una búsqueda cuando se envía el formulario.
    if ($guardarBusqueda) {
        if ($busqueda !== "") {
            guardarBusqueda($pdo, $busqueda);
        }

        // Quitamos la marca de envío para que recargar no duplique la búsqueda.
        header("Location: index.php?buscar=" . urlencode($busqueda) . "&orden=" . urlencode($ordenElegido));
        exit;
    }

    $categorias = obtenerCategorias($pdo);

    $categoriaId = null;
    if ($categoriaElegida !== "") {
        $categoriaId = filter_var(
            $categoriaElegida,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );
        if ($categoriaId === false) {
            $categoriaId = 0;
        }
    }

    $filtros = crearFiltrosAlimentos($busqueda, $categoriaId);
    $totalAlimentos = contarAlimentos($pdo, $filtros);
    $totalPaginas = (int) ceil($totalAlimentos / $porPagina);

    if ($totalPaginas > 0 && $pagina > $totalPaginas) {
        $pagina = $totalPaginas;
    }

    $desplazamiento = ($pagina - 1) * $porPagina;
    $alimentos = obtenerAlimentosPorPagina($pdo, $filtros, $porPagina, $desplazamiento, $ordenElegido);
} catch (PDOException $error) {
    error_log("Error al consultar NutriFood: " . $error->getMessage());
    http_response_code(500);
    $errorBaseDatos = true;
}

$parametrosPaginacion = ["por_pagina" => $porPagina, "orden" => $ordenElegido];
if ($busqueda !== "") {
    $parametrosPaginacion["buscar"] = $busqueda;
}
if ($categoriaElegida !== "") {
    $parametrosPaginacion["categoria"] = $categoriaElegida;
}

require __DIR__ . "/../vista/inicio.php";
