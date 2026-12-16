<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NutriFood | Alimentación</title>
    <link rel="icon" type="image/png" href="images/logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inder&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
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
                <?php if (!empty($_SESSION["usuario"]["admin"])): ?>
                    <li><a href="usuarios.php">Usuarios</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php if ($usuarioActual !== null): ?>
            <div class="acceso-usuario">
                <a class="usuario-icono" href="perfil.php" title="Editar perfil de <?= htmlspecialchars($usuarioActual["nickname"], ENT_QUOTES, 'UTF-8') ?>" aria-label="Editar mi perfil">
                <?php if (!empty($usuarioActual["foto_usuario"])): ?>
                    <img class="foto-perfil-mini" src="images/Usuarios/<?= htmlspecialchars($usuarioActual["foto_usuario"], ENT_QUOTES, 'UTF-8') ?>" alt="Foto de perfil">
                <?php else: ?>
                    <img src="images/logo_usuario.png" alt="Editar perfil">
                <?php endif; ?>
            </a>
                <a class="login-enlace" href="logout.php">Cerrar sesión</a>
            </div>
        <?php else: ?>
            <div class="acceso-anonimo">
                <a class="login-enlace" href="login.php">Iniciar sesión</a>
                <a class="registro-enlace-header" href="registro.php">Registrarse</a>
            </div>
        <?php endif; ?>
    </header>

    <main id="main">
        <section class="hero">
            <div class="hero-texto">
                <h1>NutriFood</h1>
                <p>Descubre la información nutricional de tus alimentos</p>
                <form class="buscador" action="index.php" method="GET">
                    <input type="hidden" name="orden" value="<?= htmlspecialchars($ordenElegido, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="guardar_busqueda" value="1">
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
                            href="index.php?categoria=<?= urlencode((string)$categoria["id"]) ?>&amp;orden=<?= urlencode($ordenElegido) ?>#alimentos">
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
                <div class="acciones-titulo-alimentos">
                    <?php if ($categoriaElegida !== "" || $busqueda !== ""): ?>
                        <a href="index.php">Mostrar todos</a>
                    <?php endif; ?>
                    <?php if ($usuarioActual !== null): ?>
                        <a class="boton-anadir-alimento" href="nuevo_alimento.php" aria-label="Añadir alimento">
                            <span aria-hidden="true">+</span> Añadir
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <form class="selector-paginacion" action="index.php#alimentos" method="GET">
                <?php if ($busqueda !== ""): ?>
                    <input type="hidden" name="buscar" value="<?= htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
                <?php if ($categoriaElegida !== ""): ?>
                    <input type="hidden" name="categoria" value="<?= htmlspecialchars($categoriaElegida, ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
                <label for="orden">Ordenar alimentos por:</label>
                <select id="orden" name="orden">
                    <?php foreach ($opcionesOrden as $valorOrden => $textoOrden): ?>
                        <option value="<?= htmlspecialchars($valorOrden, ENT_QUOTES, 'UTF-8') ?>" <?= $ordenElegido === $valorOrden ? "selected" : "" ?>><?= htmlspecialchars($textoOrden, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="por_pagina">Alimentos por página:</label>
                <select id="por_pagina" name="por_pagina">
                    <?php foreach ($opcionesPorPagina as $opcion): ?>
                        <option value="<?= $opcion ?>" <?= $porPagina === $opcion ? "selected" : "" ?>><?= $opcion ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Aplicar</button>
            </form>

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

            <?php if (!$errorBaseDatos && $totalPaginas > 1): ?>
                <nav class="paginacion" aria-label="Paginación de alimentos">
                    <?php if ($pagina > 1): ?>
                        <?php $urlAnterior = "index.php?" . http_build_query($parametrosPaginacion + ["pagina" => $pagina - 1]) . "#alimentos"; ?>
                        <a href="<?= htmlspecialchars($urlAnterior, ENT_QUOTES, 'UTF-8') ?>" aria-label="Página anterior">&lt;</a>
                    <?php else: ?>
                        <span class="pagina-deshabilitada" aria-disabled="true">&lt;</span>
                    <?php endif; ?>

                    <?php for ($numero = 1; $numero <= $totalPaginas; $numero++): ?>
                        <?php $urlPagina = "index.php?" . http_build_query($parametrosPaginacion + ["pagina" => $numero]) . "#alimentos"; ?>
                        <a href="<?= htmlspecialchars($urlPagina, ENT_QUOTES, 'UTF-8') ?>"
                            <?= $numero === $pagina ? 'class="pagina-activa" aria-current="page"' : "" ?>><?= $numero ?></a>
                    <?php endfor; ?>

                    <?php if ($pagina < $totalPaginas): ?>
                        <?php $urlSiguiente = "index.php?" . http_build_query($parametrosPaginacion + ["pagina" => $pagina + 1]) . "#alimentos"; ?>
                        <a href="<?= htmlspecialchars($urlSiguiente, ENT_QUOTES, 'UTF-8') ?>" aria-label="Página siguiente">&gt;</a>
                    <?php else: ?>
                        <span class="pagina-deshabilitada" aria-disabled="true">&gt;</span>
                    <?php endif; ?>
                </nav>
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
