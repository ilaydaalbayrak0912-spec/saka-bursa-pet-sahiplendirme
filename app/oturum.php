<?php
require_once __DIR__.'/database.php';
ini_set('session.use_strict_mode', '1');
session_name('SAKASESSID');
session_set_cookie_params([
    'httponly'=>true, 'samesite'=>'Lax',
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
