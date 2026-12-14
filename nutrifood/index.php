<?php
$busqueda = isset($_GET["buscar"]) && is_string($_GET["buscar"])
    ? trim($_GET["buscar"])
    : "";
$categoriaElegida = isset($_GET["categoria"]) && is_string($_GET["categoria"])
    ? trim($_GET["categoria"])
    : "";
$categorias = [];
$alimentos = [];
$errorBaseDatos = false;

try {
    require_once __DIR__ . "/db.php";

    $consultaCategorias = $pdo->query(
        "SELECT id, nombre, icono FROM categorias ORDER BY id"
    );
    $categorias = $consultaCategorias->fetchAll();

    // Relacionamos cada alimento con su categoría para mostrar el nombre de esta.
    $sql = "SELECT a.id, a.nombre, a.descripcion, a.imagen, c.nombre AS categoria_nombre
            FROM alimentos a
            INNER JOIN categorias c ON c.id = a.categoria_id";
    $condiciones = [];
    $parametros = [];

    if ($busqueda !== "") {
        // El símbolo % permite encontrar el texto dentro del nombre o la descripción.
        $condiciones[] = "(a.nombre LIKE :buscar_nombre OR a.descripcion LIKE :buscar_descripcion)";
        $termino = "%" . $busqueda . "%";
        $parametros[":buscar_nombre"] = $termino;
        $parametros[":buscar_descripcion"] = $termino;
    }

    if ($categoriaElegida !== "") {
        $categoriaId = filter_var(
            $categoriaElegida,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );
        $condiciones[] = "a.categoria_id = :categoria_id";
        $parametros[":categoria_id"] = $categoriaId === false ? 0 : $categoriaId;
    }

    // Añadimos solo los filtros que haya elegido el usuario.
    if ($condiciones) {
        $sql .= " WHERE " . implode(" AND ", $condiciones);
    }
    $sql .= " ORDER BY a.id";

    // prepare() y execute() pasan los valores aparte de la consulta SQL.
    $consultaAlimentos = $pdo->prepare($sql);
    $consultaAlimentos->execute($parametros);
    $alimentos = $consultaAlimentos->fetchAll();
} catch (PDOException $error) {
    error_log("Error al consultar NutriFood: " . $error->getMessage());
    http_response_code(500);
    $errorBaseDatos = true;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NutriFood | Alimentación</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inder&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <a href="#main" class="skip-link">
        Saltar al contenido principal
    </a>
    <header class="header">
        <a class="logo-mini" href="index.php" aria-label="NutriFood, inicio">
            <img src="images/logo.png" alt="Logo de NutriFood">
        </a>
        <nav class="nav" aria-label="Navegación principal">
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="index.php#categorias">Categorías</a></li>
                <li><a href="index.php#alimentos">Alimentos</a></li>
            </ul>
        </nav>
        <a class="login-enlace" href="login.php">Iniciar sesión</a>
    </header>

    <main id="main">
        <section class="hero">
            <div class="hero-texto">
                <h1>NutriFood</h1>
                <p>Descubre la información nutricional de tus alimentos</p>
                <form class="buscador" action="index.php" method="GET">
                    <label class="solo-lectores" for="buscar">Buscar alimentos</label>
                    <input type="search" id="buscar" name="buscar" placeholder="Busca un alimento..."
                        value="<?= htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit">Buscar</button>
                </form>
            </div>
            <div class="hero-ilustracion">
                <img src="images/imagen_decorativa.png" alt="">
            </div>
        </section>

        <section class="seccion" id="categorias">
            <h2>Categorías</h2>
            <div class="categorias-grid">
                <?php if ($errorBaseDatos): ?>
                    <p class="sin-resultados" role="alert">No se pueden cargar las categorías en este momento.</p>
                <?php else: ?>
                    <?php foreach ($categorias as $categoria): ?>
                        <a class="categoria-card"
                            href="index.php?categoria=<?= urlencode((string)$categoria["id"]) ?>#alimentos">
                            <span class="categoria-nombre"><?= htmlspecialchars($categoria["nombre"], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="categoria-icono"><?= htmlspecialchars((string)$categoria["icono"], ENT_QUOTES, 'UTF-8') ?></span>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <section class="seccion alimentos-seccion" id="alimentos">
            <div class="titulo-alimentos">
                <h2>Alimentos</h2>
                <?php if ($categoriaElegida !== "" || $busqueda !== ""): ?>
                    <a href="index.php">Mostrar todos</a>
                <?php endif; ?>
            </div>

            <?php if ($errorBaseDatos): ?>
                <p class="sin-resultados" role="alert">No se pueden cargar los alimentos en este momento.</p>
            <?php elseif (count($alimentos) > 0): ?>
                <div class="alimentos-grid">
                    <?php foreach ($alimentos as $alimento): ?>
                        <article class="alimento-card">
                            <a class="alimento-imagen" href="alimento.php?id=<?= urlencode((string)$alimento["id"]) ?>">
                                <img src="images/Alimentos/<?= htmlspecialchars((string)$alimento["imagen"], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($alimento["nombre"], ENT_QUOTES, 'UTF-8') ?>">
                            </a>
                            <h3><?= htmlspecialchars($alimento["nombre"], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="descripcion-corta"><?= htmlspecialchars((string)$alimento["descripcion"], ENT_QUOTES, 'UTF-8') ?></p>
                            <span class="etiqueta"><?= htmlspecialchars($alimento["categoria_nombre"], ENT_QUOTES, 'UTF-8') ?></span>
                            <a class="detalle-enlace" href="alimento.php?id=<?= urlencode((string)$alimento["id"]) ?>"
                                aria-label="Ver detalles de <?= htmlspecialchars($alimento["nombre"], ENT_QUOTES, 'UTF-8') ?>">
                                Ver detalles
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="sin-resultados">No se han encontrado alimentos con esos criterios.</p>
            <?php endif; ?>

        </section>
    </main>

    <footer class="footer">
        <div class="footer-descripcion">
            <p class="footer-logo">NutriFood</p>
            <p>Descubre la información nutricional de tus alimentos de forma clara y accesible.</p>
        </div>
        <div class="footer-enlaces">
            <ul>
                <li><a href="#categorias">Categorías</a></li>
                <li><a href="#alimentos">Alimentos</a></li>
            </ul>
        </div>
        <p class="copyright">© <?= date("Y") ?> NutriFood<br>Información nutricional orientativa</p>
    </footer>
</body>

</html>
