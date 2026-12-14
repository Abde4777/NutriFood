<?php
$host = "localhost";
$database = "nutrifood_db";
$username = "root";
$password = "";
$dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password);
} catch (PDOException $error) {
    die("Error de conexión a la base de datos: " . $error->getMessage());
}
