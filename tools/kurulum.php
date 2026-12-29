<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') exit;
require_once __DIR__.'/../app/database.php';

try {
    if (!extension_loaded('pdo_mysql') || !extension_loaded('mbstring')) {
        throw new DomainException('PHP için pdo_mysql ve mbstring eklentilerini açın.');
    }
    $dosya = __DIR__.'/../config/database.local.php';
    $yeni = !is_file($dosya);
    if ($yeni) {
        $ini = dirname(PHP_BINARY, 2).'/mysql/bin/my.ini';
        if (!is_file($ini) || !preg_match('/^\[mysqld\]\s*.*?^port\s*=\s*(\d+)/mis', file_get_contents($ini), $m)) {
            throw new DomainException('XAMPP portu bulunamadı. config/database.local.php dosyasını kendi ayarlarınızla oluşturun.');
        }
        $cfg = ['host'=>'127.0.0.1','port'=>(int)$m[1],'name'=>'saka','user'=>'root','password'=>''];
    } else {
        $cfg = require $dosya;
    }
    if (!in_array($cfg['host'] ?? '', ['localhost','127.0.0.1','::1'], true)
        || !preg_match('/^saka(?:_[a-z0-9_]+)?$/iD', $cfg['name'] ?? '')) {
        throw new DomainException('Bu araç yalnızca yerel Saka veritabanını kurar.');
    }
    $port = (int)$cfg['port'];
    $db = new PDO("mysql:host={$cfg['host']};port=$port;charset=utf8mb4", $cfg['user'], $cfg['password'],
        [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    try {
        $db->exec("USE ".'`'.$cfg['name'].'`');
    } catch (PDOException $ex) {
        if (($ex->errorInfo[1] ?? null) !== 1049) throw $ex;
        $db->exec('CREATE DATABASE `'.$cfg['name'].'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        $db->exec('USE `'.$cfg['name'].'`');
    }
    $mevcut = $db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    $sql = file_get_contents(__DIR__.'/../database/setup.sql');
    $sql = substr($sql, strpos($sql, 'CREATE TABLE'));
    foreach (preg_split('/;\s*(?:\r?\n|$)/', $sql) as $komut) {
        if (trim($komut)==='') continue;
        if (preg_match('/^CREATE TABLE IF NOT EXISTS (\w+)/', trim($komut), $m)) {
            if (in_array($m[1], $mevcut, true)) continue;
        } elseif (in_array('ilanlar', $mevcut, true)) {
            continue;
        }
        $db->exec($komut);
    }
    if ($yeni) {
        $fp = fopen($dosya, 'x');
        if (!$fp) throw new DomainException('Yerel ayar dosyası oluşturulamadı.');
        fwrite($fp, "<?php\nreturn ".var_export($cfg, true).";\n");
        fclose($fp);
    }
    echo "Veritabanı hazır. Port $port. İlan sayısı ",$db->query('SELECT COUNT(*) FROM ilanlar')->fetchColumn(),PHP_EOL;
    if (!$db->query("SELECT COUNT(*) FROM kullanicilar WHERE rol='admin'")->fetchColumn()) {
        $argv[1] = 'admin@saka.test';
        echo "Yerel yönetici hesabı admin@saka.test\nYalnızca bir kez gösterilen parolayı kaydedin.\n";
        require __DIR__.'/yonetici.php';
    } else {
        echo "Mevcut yönetici hesabı korundu.\n";
    }
} catch (DomainException $e) {
    fwrite(STDERR, $e->getMessage().PHP_EOL);
    exit(1);
} catch (Throwable $e) {
    fwrite(STDERR, "Kurulum tamamlanamadı. XAMPP MySQL servisini, config/database.local.php içindeki portu ve yerel kullanıcı yetkilerini kontrol edin.\n");
    exit(1);
}
