<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $alimentoSeleccionado !== null ? htmlspecialchars($alimentoSeleccionado["nombre"], ENT_QUOTES, 'UTF-8') : "Alimento no encontrado" ?> | NutriFood</title>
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

    <main id="main" class="detalle-seccion">
        <?php if ($alimentoSeleccionado !== null): ?>
            <div class="detalle-layout">
                <section class="detalle-producto">
                    <h1 class="detalle-titulo"><?= htmlspecialchars($alimentoSeleccionado["nombre"], ENT_QUOTES, 'UTF-8') ?></h1>
                    <div class="detalle-imagen">
                        <img src="images/Alimentos/<?= htmlspecialchars((string)$alimentoSeleccionado["imagen"], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($alimentoSeleccionado["nombre"], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <?php if (!empty($alimentoSeleccionado["autor_nickname"])): ?>
                        <p class="autor-alimento">Publicado por: <?= htmlspecialchars($alimentoSeleccionado["autor_nickname"], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php elseif ($alimentoSinPropietario && $usuarioActual !== null): ?>
                        <form action="reclamar_alimento.php" method="POST">
                            <input type="hidden" name="alimento_id" value="<?= (int) $alimentoSeleccionado["id"] ?>">
                            <button class="boton-anadir-alimento" type="submit">Administrar como autor</button>
                        </form>
                    <?php elseif ($alimentoSinPropietario): ?>
                        <p class="autor-alimento">Este alimento no tiene propietario. <a href="login.php">Inicia sesión</a> para administrarlo como autor.</p>
                    <?php endif; ?>
                    <?php if ($esPropietario): ?>
                        <div class="acciones-propietario">
                            <a class="boton-modificar-alimento" href="editar_alimento.php?id=<?= (int) $alimentoSeleccionado["id"] ?>">
                                <span aria-hidden="true">✎</span> Modificar
                            </a>
                            <form action="eliminar_alimento.php" method="POST"
                                onsubmit="return confirm('¿Seguro que quieres eliminar este alimento?');">
                                <input type="hidden" name="id" value="<?= (int) $alimentoSeleccionado["id"] ?>">
                                <button class="boton-eliminar-alimento" type="submit">
                                    <span aria-hidden="true">×</span> Eliminar
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                    <p class="volver-alimentos"><a href="index.php#alimentos">← Volver a los alimentos</a></p>
                </section>

                <div class="detalle-informacion">
                    <section class="detalle-bloque">
                        <h2>Descripción</h2>
                        <p><?= htmlspecialchars((string)$alimentoSeleccionado["descripcion"], ENT_QUOTES, 'UTF-8') ?></p>
                    </section>

                    <section class="detalle-bloque">
                        <h2>Ingredientes</h2>
                        <p><?= htmlspecialchars((string)$alimentoSeleccionado["ingredientes"], ENT_QUOTES, 'UTF-8') ?></p>
                    </section>

                    <section class="detalle-bloque">
                        <h2>Valor nutricional</h2>
                        <div class="tabla-contenedor">
                            <table class="tabla-nutricional">
                                <thead>
                                    <tr>
                                        <th scope="col">Componente</th>
                                        <th scope="col">Por 100 g</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Valor energético</td>
                                        <td><?= isset($alimentoSeleccionado["kcal"]) ? htmlspecialchars((string)$alimentoSeleccionado["kcal"], ENT_QUOTES, 'UTF-8') . " kcal" : "" ?></td>
                                    </tr>
                                    <tr>
                                        <td>Grasas</td>
                                        <td><?= isset($alimentoSeleccionado["grasas"]) ? htmlspecialchars((string)$alimentoSeleccionado["grasas"], ENT_QUOTES, 'UTF-8') . " g" : "" ?></td>
                                    </tr>
                                    <tr>
                                        <td>de las cuales saturadas</td>
                                        <td><?= isset($alimentoSeleccionado["grasas_saturadas"]) ? htmlspecialchars((string)$alimentoSeleccionado["grasas_saturadas"], ENT_QUOTES, 'UTF-8') . " g" : "" ?></td>
                                    </tr>
                                    <tr>
                                        <td>Hidratos de carbono</td>
                                        <td><?= isset($alimentoSeleccionado["hidratos"]) ? htmlspecialchars((string)$alimentoSeleccionado["hidratos"], ENT_QUOTES, 'UTF-8') . " g" : "" ?></td>
                                    </tr>
                                    <tr>
                                        <td>de los cuales azúcares</td>
                                        <td><?= isset($alimentoSeleccionado["azucares"]) ? htmlspecialchars((string)$alimentoSeleccionado["azucares"], ENT_QUOTES, 'UTF-8') . " g" : "" ?></td>
                                    </tr>
                                    <tr>
                                        <td>Fibra</td>
                                        <td><?= isset($alimentoSeleccionado["fibra"]) ? htmlspecialchars((string)$alimentoSeleccionado["fibra"], ENT_QUOTES, 'UTF-8') . " g" : "" ?></td>
                                    </tr>
                                    <tr>
                                        <td>Proteínas</td>
                                        <td><?= isset($alimentoSeleccionado["proteinas"]) ? htmlspecialchars((string)$alimentoSeleccionado["proteinas"], ENT_QUOTES, 'UTF-8') . " g" : "" ?></td>
                                    </tr>
                                    <tr>
                                        <td>Sal</td>
                                        <td><?= isset($alimentoSeleccionado["sal"]) ? htmlspecialchars((string)$alimentoSeleccionado["sal"], ENT_QUOTES, 'UTF-8') . " g" : "" ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </div>
        <?php elseif ($errorBaseDatos): ?>
            <h1>No se puede cargar el alimento</h1>
            <p>Inténtalo de nuevo más tarde.</p>
            <a href="index.php#alimentos">Volver a los alimentos</a>
        <?php else: ?>
            <h1>Alimento no encontrado</h1>
            <p>El alimento que buscas no existe.</p>
            <a href="index.php#alimentos">Volver a los alimentos</a>
        <?php endif; ?>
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
