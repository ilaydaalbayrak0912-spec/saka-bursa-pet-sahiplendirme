<?php
require_once __DIR__.'/database.php';
ini_set('session.use_strict_mode', '1');
// Aynı bilgisayarda farklı proje kopyaları oturum paylaşmasın.
$kok = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
if (basename($kok) === 'admin') $kok = dirname($kok);
$kok = rtrim(str_replace('\\', '/', $kok), '/').'/';
session_name('SAKA'.substr(hash('sha256', __DIR__), 0, 12));
session_set_cookie_params([
    'path'=>$kok, 'httponly'=>true, 'samesite'=>'Lax',
    'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
]);
session_start();
header('Cache-Control: no-store');
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function sakaPost(string $alan): string {
    return is_string($_POST[$alan] ?? null) ? trim($_POST[$alan]) : '';
}
function istekKontrol(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['csrf'], sakaPost('csrf_token'))) {
        http_response_code(403);
        exit('İstek doğrulanamadı. Sayfayı yenileyip tekrar deneyin.');
    }
}
function yoneticiGerekli(): void {
    if (empty($_SESSION['admin_id'])) {
        header('Location: giris.php', true, 303);
        exit;
    }
    $q = sakaDb()->prepare("SELECT ad_soyad FROM kullanicilar WHERE id=? AND rol='admin'");
    $q->execute([$_SESSION['admin_id'] ?? 0]);
    $ad = $q->fetchColumn();
    if (!$ad || time() - ($_SESSION['son'] ?? 0) > 1800) {
        unset($_SESSION['admin_id'], $_SESSION['admin_ad']);
        header('Location: giris.php', true, 303);
        exit;
    }
    $_SESSION['admin_ad'] = $ad;
    $_SESSION['son'] = time();
}
