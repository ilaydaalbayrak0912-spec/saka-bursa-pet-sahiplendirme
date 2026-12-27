<?php
declare(strict_types=1);

function sakaDb(): PDO
{
    static $db;
    if ($db instanceof PDO) {
        return $db;
    }

    $path = __DIR__ . '/../config/database.local.php';
    if (!is_file($path)) {
        throw new RuntimeException('Yerel bağlantı ayarları eksik. README dosyasına bakın.');
    }
    $config = require $path;
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $config['host'], $config['port'], $config['name']);
    $db = new PDO($dsn, $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $db;
}
