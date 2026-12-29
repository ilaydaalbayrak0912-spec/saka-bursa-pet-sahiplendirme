<?php
if (PHP_SAPI !== 'cli') exit;
require_once __DIR__.'/../app/database.php';
$eposta = $argv[1] ?? '';
if (!filter_var($eposta, FILTER_VALIDATE_EMAIL) || strlen($eposta)>150) {
    fwrite(STDERR, "Kullanım: php tools/yonetici.php eposta\n");
    exit(1);
}
$db = sakaDb();
if ($db->query("SELECT COUNT(*) FROM kullanicilar WHERE rol='admin'")->fetchColumn()) {
    fwrite(STDERR, "Yönetici zaten var. Hesap değiştirilmedi.\n");
    exit(2);
}
$sifre = bin2hex(random_bytes(14));
$q = $db->prepare("INSERT INTO kullanicilar(ad_soyad,eposta,sifre,rol) VALUES ('Saka',?,?,'admin')");
$q->execute([$eposta, password_hash($sifre, PASSWORD_DEFAULT)]);
echo $sifre, PHP_EOL;
