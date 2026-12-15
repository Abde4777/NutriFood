<?php
require_once __DIR__ . "/../sesion.php";
require_once __DIR__ . "/../../modelo/configuracion.php";
iniciarSesionUsuario();

// HybridAuth necesita el autoload de Composer; lo pausamos durante esta prueba.
$_SESSION["mensaje_login"] = "El acceso con GitHub está pausado temporalmente para probar el proyecto sin autoload.php.";
header("Location: ../../login.php");
exit;
