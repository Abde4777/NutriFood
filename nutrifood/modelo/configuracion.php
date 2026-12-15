<?php
// Carga temporal del archivo .env con PHP, sin usar autoload.php.
$rutaEnv = dirname(__DIR__) . "/.env";
$variables = file_exists($rutaEnv) ? parse_ini_file($rutaEnv, false, INI_SCANNER_RAW) : [];

if (is_array($variables)) {
    foreach ($variables as $nombre => $valor) {
        $_ENV[$nombre] = $valor;
    }
}
