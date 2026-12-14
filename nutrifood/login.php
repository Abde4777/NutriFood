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
            <p class="mensaje-estatico">Esta pantalla es solo una maqueta. El inicio de sesión no está activo.</p>

            <div class="login-form">
                <label for="usuario">Usuario</label>
                <input type="text" id="usuario" autocomplete="username">
                <label for="contrasena">Contraseña</label>
                <input type="password" id="contrasena" autocomplete="current-password">
                <button type="button">Iniciar sesión</button>
            </div>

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
