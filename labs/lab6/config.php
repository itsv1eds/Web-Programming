<?php
declare(strict_types=1);

$dsn = getenv('SITE_DB_DSN') ?: 'mysql:host=localhost;dbname=site;charset=utf8mb4';
$username = getenv('SITE_DB_USER') ?: 'root';
$password = getenv('SITE_DB_PASSWORD') ?: '';

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $exception) {
    exit('Ошибка подключения к базе данных. Проверьте настройки config.php.');
}
