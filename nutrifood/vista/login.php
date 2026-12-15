<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | NutriFood</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inder&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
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
            <?php if ($mensajeLogin !== ""): ?>
                <p class="mensaje-error" role="alert"><?= htmlspecialchars($mensajeLogin, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if ($errorLogin !== ""): ?>
                <p class="mensaje-error" role="alert"><?= htmlspecialchars($errorLogin, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form class="login-form" action="login.php" method="POST">
                <label for="identificador">Usuario o correo electrónico</label>
                <input type="text" id="identificador" name="identificador" autocomplete="username"
                    value="<?= htmlspecialchars($identificador, ENT_QUOTES, 'UTF-8') ?>" required>
                <label for="contrasena">Contraseña</label>
                <input type="password" id="contrasena" name="contrasena" autocomplete="current-password" required>
                <button type="submit">Iniciar sesión</button>
            </form>

            <div class="separador"><span>o</span></div>
            <a class="login-social login-github" href="controlador/oauth/github.php" aria-label="Continuar con GitHub">
                <svg aria-hidden="true" viewBox="0 0 24 24" width="20" height="20">
                    <path fill="currentColor" d="M12 .9a11.1 11.1 0 0 0-3.51 21.63c.56.1.76-.24.76-.54v-2.1c-3.1.68-3.76-1.32-3.76-1.32-.5-1.3-1.24-1.65-1.24-1.65-1.01-.7.08-.69.08-.69 1.12.08 1.71 1.15 1.71 1.15 1 .1.82 2.45 3.35 1.73.1-.73.39-1.23.7-1.51-2.47-.28-5.06-1.24-5.06-5.5 0-1.22.44-2.21 1.15-2.99-.12-.28-.5-1.42.11-2.95 0 0 .94-.3 3.05 1.14a10.6 10.6 0 0 1 5.55 0c2.12-1.44 3.05-1.14 3.05-1.14.61 1.53.23 2.67.11 2.95.72.78 1.15 1.77 1.15 2.99 0 4.27-2.59 5.21-5.07 5.49.4.35.75 1.02.75 2.06v3.05c0 .3.2.65.77.54A11.1 11.1 0 0 0 12 .9Z"/>
                </svg>
                Continuar con GitHub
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
