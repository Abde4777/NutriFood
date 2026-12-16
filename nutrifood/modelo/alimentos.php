<?php
function obtenerCategorias($pdo)
{
    $consulta = $pdo->query(
        "SELECT id, nombre, icono FROM categorias ORDER BY id"
    );

    return $consulta->fetchAll();
}

function guardarBusqueda($pdo, $termino)
{
    $consulta = $pdo->prepare(
        "INSERT INTO busquedas (termino) VALUES (:termino)"
    );
    $consulta->execute([":termino" => $termino]);
}
function crearFiltrosAlimentos($busqueda, $categoriaId)
{
    $condiciones = [];
    $parametros = [];

    if ($busqueda !== "") {
        $condiciones[] = "(a.nombre LIKE :buscar_nombre OR a.descripcion LIKE :buscar_descripcion)";
        $termino = "%" . $busqueda . "%";
        $parametros[":buscar_nombre"] = $termino;
        $parametros[":buscar_descripcion"] = $termino;
    }

    if ($categoriaId !== null) {
        $condiciones[] = "a.categoria_id = :categoria_id";
        $parametros[":categoria_id"] = $categoriaId;
    }

    $sql = "";
    if ($condiciones) {
        $sql = " WHERE " . implode(" AND ", $condiciones);
    }

    return ["sql" => $sql, "parametros" => $parametros];
}

function contarAlimentos($pdo, $filtros)
{
    $sql = "SELECT COUNT(*)
            FROM alimentos a
            INNER JOIN categorias c ON c.id = a.categoria_id"
        . $filtros["sql"];

    $consulta = $pdo->prepare($sql);
    $consulta->execute($filtros["parametros"]);

    return (int) $consulta->fetchColumn();
}

function obtenerAlimentosPorPagina($pdo, $filtros, $porPagina, $desplazamiento, $ordenElegido)
{
    $ordenesPermitidos = [
        "fecha_desc" => "a.creado_en DESC",
        "fecha_asc" => "a.creado_en ASC",
        "nombre_asc" => "a.nombre ASC",
        "nombre_desc" => "a.nombre DESC",
    ];
    if (!isset($ordenesPermitidos[$ordenElegido])) {
        $ordenElegido = "fecha_desc";
    }

    $sql = "SELECT a.id, a.nombre, a.descripcion, a.imagen, c.nombre AS categoria_nombre
            FROM alimentos a
            INNER JOIN categorias c ON c.id = a.categoria_id"
        . $filtros["sql"]
        . " ORDER BY " . $ordenesPermitidos[$ordenElegido] . ", a.id ASC"
        . " LIMIT " . (int) $porPagina
        . " OFFSET " . (int) $desplazamiento;

    $consulta = $pdo->prepare($sql);
    $consulta->execute($filtros["parametros"]);

    return $consulta->fetchAll();
}

function obtenerAlimentoPorId($pdo, $id)
{
    $consulta = $pdo->prepare(
        "SELECT a.id, a.nombre, a.descripcion, a.ingredientes, a.imagen, a.usuario_id,
                u.nickname AS autor_nickname,
                a.kcal, a.grasas, a.grasas_saturadas, a.hidratos, a.azucares,
                a.fibra, a.proteinas, a.sal
         FROM alimentos a
         LEFT JOIN usuarios u ON u.id = a.usuario_id
         WHERE a.id = :id"
    );
    $consulta->execute([":id" => $id]);

    return $consulta->fetch();
}

function obtenerAlimentoPropio($pdo, $id, $usuarioId)
{
    $consulta = $pdo->prepare(
        "SELECT id, nombre, descripcion, ingredientes, categoria_id, imagen,
                kcal, grasas, grasas_saturadas, hidratos, azucares,
                fibra, proteinas, sal
         FROM alimentos
         WHERE id = :id AND usuario_id = :usuario_id"
    );
    $consulta->execute([
        ":id" => $id,
        ":usuario_id" => $usuarioId,
    ]);

    return $consulta->fetch();
}

function insertarAlimento($pdo, $datos, $usuarioId, $imagen)
{
    $consulta = $pdo->prepare(
        "INSERT INTO alimentos
            (nombre, descripcion, ingredientes, categoria_id, usuario_id, imagen,
             kcal, grasas, grasas_saturadas, hidratos, azucares, fibra, proteinas, sal)
         VALUES
            (:nombre, :descripcion, :ingredientes, :categoria_id, :usuario_id, :imagen,
             :kcal, :grasas, :grasas_saturadas, :hidratos, :azucares, :fibra, :proteinas, :sal)"
    );
    $consulta->execute([
        ":nombre" => $datos["nombre"],
        ":descripcion" => $datos["descripcion"],
        ":ingredientes" => $datos["ingredientes"],
        ":categoria_id" => $datos["categoria_id"],
        ":usuario_id" => $usuarioId,
        ":imagen" => $imagen,
        ":kcal" => $datos["kcal"],
        ":grasas" => $datos["grasas"],
        ":grasas_saturadas" => $datos["grasas_saturadas"],
        ":hidratos" => $datos["hidratos"],
        ":azucares" => $datos["azucares"],
        ":fibra" => $datos["fibra"],
        ":proteinas" => $datos["proteinas"],
        ":sal" => $datos["sal"],
    ]);

    return (int) $pdo->lastInsertId();
}

function actualizarAlimentoPropio($pdo, $id, $datos, $usuarioId, $imagen)
{
    $consulta = $pdo->prepare(
        "UPDATE alimentos
         SET nombre = :nombre,
             descripcion = :descripcion,
             ingredientes = :ingredientes,
             categoria_id = :categoria_id,
             imagen = :imagen,
             kcal = :kcal,
             grasas = :grasas,
             grasas_saturadas = :grasas_saturadas,
             hidratos = :hidratos,
             azucares = :azucares,
             fibra = :fibra,
             proteinas = :proteinas,
             sal = :sal
         WHERE id = :id AND usuario_id = :usuario_id"
    );
    $consulta->execute([
        ":nombre" => $datos["nombre"],
        ":descripcion" => $datos["descripcion"],
        ":ingredientes" => $datos["ingredientes"],
        ":categoria_id" => $datos["categoria_id"],
        ":imagen" => $imagen,
        ":kcal" => $datos["kcal"],
        ":grasas" => $datos["grasas"],
        ":grasas_saturadas" => $datos["grasas_saturadas"],
        ":hidratos" => $datos["hidratos"],
        ":azucares" => $datos["azucares"],
        ":fibra" => $datos["fibra"],
        ":proteinas" => $datos["proteinas"],
        ":sal" => $datos["sal"],
        ":id" => $id,
        ":usuario_id" => $usuarioId,
    ]);
}

function eliminarAlimentoPropio($pdo, $id, $usuarioId)
{
    $consulta = $pdo->prepare(
        "DELETE FROM alimentos WHERE id = :id AND usuario_id = :usuario_id"
    );
    $consulta->execute([
        ":id" => $id,
        ":usuario_id" => $usuarioId,
    ]);

    return $consulta->rowCount() > 0;
}

function reclamarAlimentoSinPropietario($pdo, $alimentoId, $usuarioId)
{
    $consulta = $pdo->prepare(
        "UPDATE alimentos SET usuario_id = :usuario_id
         WHERE id = :id AND usuario_id IS NULL"
    );
    $consulta->execute([":usuario_id" => $usuarioId, ":id" => $alimentoId]);
    return $consulta->rowCount() > 0;
}
