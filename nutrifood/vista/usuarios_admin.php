<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios | NutriFood</title>
    <link rel="icon" type="image/png" href="images/logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inder&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="pagina-usuarios">
    <a href="#main" class="skip-link">Saltar al contenido principal</a>
    <header class="header">
        <a class="logo-mini" href="index.php" aria-label="NutriFood, inicio"><img src="images/logo.png" alt="Logo de NutriFood"></a>
        <nav class="nav" aria-label="Navegación principal">
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="index.php#categorias">Categorías</a></li>
                <li><a href="index.php#alimentos">Alimentos</a></li>
                <li><a href="usuarios.php" class="activo" aria-current="page">Usuarios</a></li>
            </ul>
        </nav>
        <div class="acceso-usuario">
            <a class="usuario-icono" href="perfil.php" title="Editar mi perfil" aria-label="Editar mi perfil">
                <?php if (!empty($_SESSION["usuario"]["foto_usuario"])): ?>
                    <img class="foto-perfil-mini" src="images/Usuarios/<?= htmlspecialchars($_SESSION["usuario"]["foto_usuario"], ENT_QUOTES, 'UTF-8') ?>" alt="Foto de perfil">
                <?php else: ?>
                    <img src="images/logo_usuario.png" alt="Editar perfil">
                <?php endif; ?>
            </a>
            <a class="login-enlace" href="logout.php">Cerrar sesión</a>
        </div>
    </header>
    <main id="main" class="usuarios-seccion">
        <h1>Usuarios</h1>
        <p>Administra las cuentas registradas en NutriFood.</p>
        <?php if ($mensajeUsuarios !== ""): ?>
            <p class="usuarios-mensaje" role="status"><?= htmlspecialchars($mensajeUsuarios, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <?php if ($errorUsuarios !== ""): ?>
            <p class="errores-formulario" role="alert"><?= htmlspecialchars($errorUsuarios, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <div class="tabla-usuarios-contenedor">
            <table class="tabla-usuarios">
                <thead>
                    <tr><th>Foto de perfil</th><th>Nickname</th><th>Nombre completo</th><th>Correo</th><th>Rol</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td>
                                <?php if (!empty($usuario["foto_usuario"])): ?>
                                    <img class="usuario-admin-foto" src="images/Usuarios/<?= htmlspecialchars($usuario["foto_usuario"], ENT_QUOTES, 'UTF-8') ?>" alt="Foto de <?= htmlspecialchars($usuario["nickname"], ENT_QUOTES, 'UTF-8') ?>">
                                <?php else: ?>
                                    <img class="usuario-admin-foto" src="images/logo_usuario.png" alt="Sin foto de perfil">
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($usuario["nickname"], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= !empty($usuario["fullname"]) ? htmlspecialchars($usuario["fullname"], ENT_QUOTES, 'UTF-8') : "—" ?></td>
                            <td><?= htmlspecialchars($usuario["email"], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int) $usuario["admin"] === 1 ? "Admin" : "Usuario" ?></td>
                            <td class="acciones-usuario-admin">
                                <?php if ((int) $usuario["id"] !== (int) $_SESSION["usuario"]["id"] && (int) $usuario["admin"] !== 1): ?>
                                    <form action="usuarios.php" method="POST">
                                        <input type="hidden" name="usuario_id" value="<?= (int) $usuario["id"] ?>">
                                        <input type="hidden" name="accion" value="hacer_admin">
                                        <button class="boton-admin" type="submit">Hacer admin</button>
                                    </form>
                                    <form action="usuarios.php" method="POST" onsubmit="return confirm('¿Seguro que quieres borrar este usuario? Sus alimentos seguirán publicados sin propietario.');">
                                        <input type="hidden" name="usuario_id" value="<?= (int) $usuario["id"] ?>">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <button class="boton-eliminar-alimento" type="submit">Eliminar</button>
                                    </form>
                                <?php else: ?>
                                    <span>Cuenta protegida</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$usuarios): ?>
                        <tr><td colspan="6">No hay usuarios registrados.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
    <footer class="footer">
        <div class="footer-descripcion">
            <p class="footer-logo">NutriFood</p>
            <p>Descubre la información nutricional de tus alimentos de forma clara y accesible.</p>
        </div>
        <div class="footer-enlaces">
            <ul>
                <li><a href="index.php#categorias">Categorías</a></li>
                <li><a href="index.php#alimentos">Alimentos</a></li>
            </ul>
        </div>
        <p class="copyright">© <?= date("Y") ?> NutriFood<br>Información nutricional orientativa</p>
    </footer>
</body>
</html>
