<?php
require_once __DIR__ . "/sesion.php";
iniciarSesionUsuario();
cerrarSesionUsuario();

header("Location: index.php");
exit;
