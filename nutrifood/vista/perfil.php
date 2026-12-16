<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi perfil | NutriFood</title>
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
            <a class="usuario-icono" href="perfil.php" title="Editar mi perfil" aria-label="Editar mi perfil">
                <?php if (!empty($usuarioPerfil["foto_usuario"])): ?>
                    <img class="foto-perfil-mini" src="images/Usuarios/<?= htmlspecialchars($usuarioPerfil["foto_usuario"], ENT_QUOTES, 'UTF-8') ?>" alt="Foto de perfil">
                <?php else: ?>
                    <img src="images/logo_usuario.png" alt="Foto de perfil predeterminada">
                <?php endif; ?>
            </a>
            <a class="login-enlace" href="logout.php">Cerrar sesión</a>
        </div>
    </header>

    <main id="main" class="perfil-seccion">
        <section class="formulario-perfil">
            <h1>Editar perfil</h1>
            <p>Actualiza los datos de tu cuenta.</p>

            <?php if ($errores): ?>
                <div class="errores-formulario" role="alert">
                    <ul>
                        <?php foreach ($errores as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <?php if ($mensajeExito !== ""): ?>
                <p class="perfil-exito" role="status"><?= htmlspecialchars($mensajeExito, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form action="perfil.php" method="POST" enctype="multipart/form-data">
                <label for="nickname">Nickname</label>
                <input type="text" id="nickname" name="nickname" maxlength="50"
                    value="<?= htmlspecialchars($datosPerfil["nickname"], ENT_QUOTES, 'UTF-8') ?>" required>

                <label for="fullname">Nombre completo</label>
                <input type="text" id="fullname" name="fullname" maxlength="120"
                    value="<?= htmlspecialchars($datosPerfil["fullname"], ENT_QUOTES, 'UTF-8') ?>">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" maxlength="254"
                    value="<?= htmlspecialchars($datosPerfil["email"], ENT_QUOTES, 'UTF-8') ?>" required>

                <div class="perfil-foto-actual">
                    <p>Foto actual</p>
                    <?php if (!empty($usuarioPerfil["foto_usuario"])): ?>
                        <img src="images/Usuarios/<?= htmlspecialchars($usuarioPerfil["foto_usuario"], ENT_QUOTES, 'UTF-8') ?>" alt="Foto de perfil actual">
                    <?php else: ?>
                        <img src="images/logo_usuario.png" alt="Foto de perfil predeterminada">
                    <?php endif; ?>
                </div>
                <label for="foto_usuario">Cambiar foto de perfil</label>
                <input type="file" id="foto_usuario" name="foto_usuario" accept="image/jpeg,image/png,image/webp">
                <small>Formatos permitidos: JPEG, PNG o WebP. Tamaño máximo: 5 MB.</small>

                <?php if (empty($usuarioPerfil["social_provider"])): ?>
                    <h2>Cambiar contraseña</h2>
                    <p>Deja estos campos vacíos si quieres conservar tu contraseña actual.</p>
                    <label for="contrasena_actual">Contraseña actual</label>
                    <input type="password" id="contrasena_actual" name="contrasena_actual" autocomplete="current-password">
                    <label for="contrasena_nueva">Nueva contraseña</label>
                    <input type="password" id="contrasena_nueva" name="contrasena_nueva" autocomplete="new-password">
                    <small>Mínimo 8 caracteres, con mayúscula, minúscula y número.</small>
                    <label for="repetir_contrasena">Repetir nueva contraseña</label>
                    <input type="password" id="repetir_contrasena" name="repetir_contrasena" autocomplete="new-password">
                <?php else: ?>
                    <p>Esta cuenta está vinculada con <?= htmlspecialchars(ucfirst($usuarioPerfil["social_provider"]), ENT_QUOTES, 'UTF-8') ?>. Para iniciar sesión, utiliza ese proveedor.</p>
                <?php endif; ?>

                <div class="acciones-formulario-alimento">
                    <button class="boton-guardar-alimento" type="submit">Guardar cambios</button>
                    <a href="index.php">Volver al inicio</a>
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
