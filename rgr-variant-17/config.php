<?php
declare(strict_types=1);

$dsn = getenv('VARIANT17_DB_DSN') ?: 'mysql:host=localhost;dbname=variant_17;charset=utf8mb4';
$dbUser = getenv('VARIANT17_DB_USER') ?: 'root';
$dbPass = getenv('VARIANT17_DB_PASSWORD') ?: '';

$pdo = new PDO($dsn, $dbUser, $dbPass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
