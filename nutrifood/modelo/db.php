<?php
require_once __DIR__ . "/configuracion.php";

$host = $_ENV["DB_HOST"] ?? "localhost";
$database = $_ENV["DB_NAME"] ?? "nutrifood_db";
$username = $_ENV["DB_USER"] ?? "root";
$password = $_ENV["DB_PASSWORD"] ?? "";
$dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";

$pdo = new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
