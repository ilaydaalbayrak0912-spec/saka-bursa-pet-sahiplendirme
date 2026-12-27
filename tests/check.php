<?php
require_once __DIR__ . '/../app/database.php';

try {
    $row = sakaDb()->query('SELECT DATABASE() AS db, @@port AS port')->fetch();
    if ($row['db'] !== 'saka') {
        throw new RuntimeException();
    }
    echo "Bağlantı başarılı. saka / {$row['port']}", PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, "Bağlantı kurulamadı. MariaDB, port, saka veritabanı ve yerel ayarları kontrol edin.\n");
    exit(1);
}
