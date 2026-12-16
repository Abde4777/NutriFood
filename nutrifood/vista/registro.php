<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro | NutriFood</title>
    <link rel="icon" type="image/png" href="images/logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inder&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
</head>
<body class="login-body">
<main id="main" class="login-layout">
    <section class="login-panel">
        <div class="login-contenedor">
            <a href="index.php" class="login-logo"><img src="images/logo.png" alt="Logo de NutriFood"></a>

            <h1>Crear cuenta</h1>
            <?php if ($errores): ?>
                <div class="mensajes-error" role="alert">
                    <ul>
                        <?php foreach ($errores as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form class="login-form" action="registro.php" method="POST">
                <label for="nickname">Nickname</label>
                <input type="text" id="nickname" name="nickname" maxlength="50" autocomplete="username"
                    value="<?= htmlspecialchars($datosFormulario["nickname"], ENT_QUOTES, 'UTF-8') ?>" required>
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" maxlength="254" autocomplete="email"
                    value="<?= htmlspecialchars($datosFormulario["email"], ENT_QUOTES, 'UTF-8') ?>" required>
                <label for="contrasena">Contraseña</label>
                <input type="password" id="contrasena" name="contrasena" autocomplete="new-password" required>
                <small class="ayuda-formulario">Mínimo 8 caracteres, con mayúscula, minúscula y número.</small>
                <label for="repetir_contrasena">Repetir contraseña</label>
                <input type="password" id="repetir_contrasena" name="repetir_contrasena" autocomplete="new-password" required>
                <button type="submit">Registrarse</button>
            </form>

            <p class="registro-enlace">¿Ya tienes una cuenta? <a href="login.php">Inicia sesión</a></p>
            <p class="boton-principal"><a href="index.php">Volver a la página principal</a></p>
        </div>
    </section>

    <aside class="login-ilustracion">
        <img src="images/imagen_decorativa.png" alt="">
    </aside>
</main>
</body>
</html>
