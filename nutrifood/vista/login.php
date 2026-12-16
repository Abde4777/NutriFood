<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | NutriFood</title>
    <link rel="icon" type="image/png" href="images/logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inder&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
    <?php if ($mostrarCaptcha && $captchaConfigurado): ?>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <?php endif; ?>
</head>
<body class="login-body">
<main id="main" class="login-layout">
    <section class="login-panel">
        <div class="login-contenedor">
            <a href="index.php" class="login-logo"><img src="images/logo.png" alt="Logo de NutriFood"></a>

            <h1>Iniciar sesión</h1>
            <?php if ($mensajeExito !== ""): ?>
                <p class="mensaje-exito" role="status"><?= htmlspecialchars($mensajeExito, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if ($errorLogin !== ""): ?>
                <p class="mensaje-error" role="alert"><?= htmlspecialchars($errorLogin, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if ($errorCaptcha !== ""): ?>
                <p class="mensaje-error" role="alert"><?= htmlspecialchars($errorCaptcha, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if ($errorSocial !== ""): ?>
                <p class="mensaje-error" role="alert"><?= htmlspecialchars($errorSocial, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form class="login-form" action="login.php" method="POST">
                <label for="identificador">Usuario o correo electrónico</label>
                <input type="text" id="identificador" name="identificador" autocomplete="username"
                    value="<?= htmlspecialchars($identificador, ENT_QUOTES, 'UTF-8') ?>" required>
                <label for="contrasena">Contraseña</label>
                <input type="password" id="contrasena" name="contrasena" autocomplete="current-password" required>
                <label class="opcion-recordarme" for="recordarme">
                    <input type="checkbox" id="recordarme" name="recordarme" value="1" <?= $recordarme ? "checked" : "" ?>>
                    Recordarme en este dispositivo
                </label>

                <?php if ($mostrarCaptcha && $captchaConfigurado): ?>
                    <div class="captcha-contenedor">
                        <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars(RECAPTCHA_SITE_KEY, ENT_QUOTES, 'UTF-8') ?>"></div>
                    </div>
                <?php endif; ?>

                <button type="submit">Iniciar sesión</button>
            </form>

            <div class="separador"><span>o</span></div>
            <a class="login-social login-github" href="github.php">
                <svg aria-hidden="true" viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M12 .9a11.1 11.1 0 0 0-3.51 21.63c.55.1.76-.24.76-.53v-2.05c-3.1.67-3.76-1.32-3.76-1.32-.5-1.29-1.24-1.63-1.24-1.63-1.01-.69.08-.68.08-.68 1.12.08 1.71 1.15 1.71 1.15 1 1.71 2.62 1.22 3.26.93.1-.72.39-1.22.71-1.5-2.48-.28-5.09-1.24-5.09-5.52 0-1.22.44-2.22 1.15-3-.12-.28-.5-1.42.11-2.96 0 0 .94-.3 3.05 1.15a10.6 10.6 0 0 1 5.55 0c2.11-1.45 3.05-1.15 3.05-1.15.61 1.54.23 2.68.11 2.96.72.78 1.15 1.78 1.15 3 0 4.29-2.61 5.23-5.1 5.51.4.35.76 1.03.76 2.08V22c0 .29.2.63.77.52A11.1 11.1 0 0 0 12 .9Z"/></svg> Continuar con GitHub
            </a>
            <p class="registro-enlace">¿Eres nuevo? <a href="registro.php">¡Regístrate!</a></p>
            <p class="boton-principal"><a href="index.php">Volver a la página principal</a></p>
        </div>
    </section>

    <aside class="login-ilustracion">
        <img src="images/imagen_decorativa.png" alt="">
    </aside>
</main>
</body>
</html>
