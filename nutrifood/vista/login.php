<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | NutriFood</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inder&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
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
            <button class="login-social" type="button" disabled><span class="google-icon">G</span>Continuar con Google</button>
            <button class="login-social" type="button" disabled><span class="apple-icon">●</span>Continuar con Apple</button>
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