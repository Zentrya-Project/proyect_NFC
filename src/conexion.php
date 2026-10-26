<?php
$host = 'localhost'; // o 'db' si usas el servicio de MySQL en Docker
$db   = 'auxilio_nfc';
$user = 'root';
$pass = ''; // Tu contraseña de MySQL
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Si la BD no está configurada aún, dejamos $pdo como null
    // Esto permite que el sistema funcione en modo fallback/demo sin romperse.
    $pdo = null;
}