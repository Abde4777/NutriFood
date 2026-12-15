<?php
require_once __DIR__ . "/../vendor/autoload.php";

// Cargamos las variables del archivo .env que está en la carpeta principal.
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();
