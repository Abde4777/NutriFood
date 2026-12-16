<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $modoEdicion ? "Modificar alimento" : "Añadir alimento" ?> | NutriFood</title>
    <link rel="icon" type="image/png" href="images/logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inder&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <a href="#main" class="skip-link">Saltar al contenido principal</a>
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
    </header>

    <main id="main" class="formulario-alimento-seccion">
        <section class="formulario-alimento">
            <h1><?= $modoEdicion ? "Modificar alimento" : "Añadir alimento" ?></h1>
            <p>Completa todos los campos. Los valores nutricionales son por cada 100 g.</p>

            <?php if ($errores): ?>
                <div class="errores-formulario" role="alert">
                    <ul>
                        <?php foreach ($errores as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= htmlspecialchars($accionFormulario, ENT_QUOTES, 'UTF-8') ?>"
                method="POST" enctype="multipart/form-data">
                <label for="nombre">Nombre del alimento</label>
                <input type="text" id="nombre" name="nombre" maxlength="150"
                    value="<?= htmlspecialchars($datosAlimento["nombre"], ENT_QUOTES, 'UTF-8') ?>" required>

                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3" required><?= htmlspecialchars($datosAlimento["descripcion"], ENT_QUOTES, 'UTF-8') ?></textarea>

                <label for="ingredientes">Ingredientes</label>
                <textarea id="ingredientes" name="ingredientes" rows="3" required><?= htmlspecialchars($datosAlimento["ingredientes"], ENT_QUOTES, 'UTF-8') ?></textarea>

                <label for="categoria_id">Categoría</label>
                <select id="categoria_id" name="categoria_id" required>
                    <option value="">Selecciona una categoría</option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= (int) $categoria["id"] ?>"
                            <?= (string) $datosAlimento["categoria_id"] === (string) $categoria["id"] ? "selected" : "" ?>>
                            <?= htmlspecialchars($categoria["nombre"], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <h2>Información nutricional por 100 g</h2>
                <div class="campos-nutricionales">
                    <div>
                        <label for="kcal">Energía (kcal)</label>
                        <input type="number" id="kcal" name="kcal" min="0" step="0.01"
                            value="<?= htmlspecialchars((string) $datosAlimento["kcal"], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div>
                        <label for="grasas">Grasas (g)</label>
                        <input type="number" id="grasas" name="grasas" min="0" step="0.01"
                            value="<?= htmlspecialchars((string) $datosAlimento["grasas"], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div>
                        <label for="grasas_saturadas">Grasas saturadas (g)</label>
                        <input type="number" id="grasas_saturadas" name="grasas_saturadas" min="0" step="0.01"
                            value="<?= htmlspecialchars((string) $datosAlimento["grasas_saturadas"], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div>
                        <label for="hidratos">Hidratos (g)</label>
                        <input type="number" id="hidratos" name="hidratos" min="0" step="0.01"
                            value="<?= htmlspecialchars((string) $datosAlimento["hidratos"], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div>
                        <label for="azucares">Azúcares (g)</label>
                        <input type="number" id="azucares" name="azucares" min="0" step="0.01"
                            value="<?= htmlspecialchars((string) $datosAlimento["azucares"], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div>
                        <label for="fibra">Fibra (g)</label>
                        <input type="number" id="fibra" name="fibra" min="0" step="0.01"
                            value="<?= htmlspecialchars((string) $datosAlimento["fibra"], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div>
                        <label for="proteinas">Proteínas (g)</label>
                        <input type="number" id="proteinas" name="proteinas" min="0" step="0.01"
                            value="<?= htmlspecialchars((string) $datosAlimento["proteinas"], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div>
                        <label for="sal">Sal (g)</label>
                        <input type="number" id="sal" name="sal" min="0" step="0.01"
                            value="<?= htmlspecialchars((string) $datosAlimento["sal"], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                </div>

                <?php if ($modoEdicion && $alimentoActual !== null && !empty($alimentoActual["imagen"])): ?>
                    <div class="imagen-actual">
                        <p>Imagen actual</p>
                        <img src="images/Alimentos/<?= htmlspecialchars((string) $alimentoActual["imagen"], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($alimentoActual["nombre"], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                <?php endif; ?>

                <label for="imagen"><?= $modoEdicion && !$imagenObligatoria ? "Cambiar imagen (opcional)" : "Imagen del alimento" ?></label>
                <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp"
                    <?= $imagenObligatoria ? "required" : "" ?>>
                <small>Formatos permitidos: JPEG, PNG o WebP. Tamaño máximo: 5 MB.</small>

                <div class="acciones-formulario-alimento">
                    <button class="boton-guardar-alimento" type="submit">
                        <?= $modoEdicion ? "Guardar cambios" : "Añadir alimento" ?>
                    </button>
                    <a href="<?= $modoEdicion ? "alimento.php?id=" . (int) $idSolicitado : "index.php#alimentos" ?>">
                        Cancelar
                    </a>
                </div>
            </form>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-descripcion">
            <p class="footer-logo">NutriFood</p>
            <p>Descubre la información nutricional de tus alimentos de forma clara y accesible.</p>
        </div>
        <p class="copyright">© <?= date("Y") ?> NutriFood<br>Información nutricional orientativa</p>
    </footer>
</body>

</html>
