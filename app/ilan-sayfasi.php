<?php
require_once __DIR__.'/katalog.php';
header('Cache-Control: no-store');
$form = $sayfa === 'form';
if (!in_array($_SERVER['REQUEST_METHOD'], $form ? ['GET','HEAD','POST'] : ['GET','HEAD'], true)) {
    header($form ? 'Allow: GET, HEAD, POST' : 'Allow: GET, HEAD');
    sakaHata(405, 'Bu sayfada henüz başvuru alınmıyor.');
}
$id = filter_var($_GET[$form ? 'ilan_id' : 'id'] ?? null, FILTER_VALIDATE_INT,
    ['options'=>['min_range'=>1, 'max_range'=>2147483647]]);
if (!$id) sakaHata(404, 'İlan bulunamadı.');
try {
    $ilan = sakaKatalog($id)[0] ?? null;
} catch (Throwable $e) {
    sakaHata(503, 'İlanlara şu anda ulaşılamıyor.');
}
if (($ilan['durum'] ?? '') === 'sahiplendirildi') sakaHata(410, 'Bu dostumuz yuvasını buldu.');
if (($ilan['durum'] ?? '') !== 'aktif') sakaHata(404, 'İlan yayında değil.');

if ($form) {
    if (!empty($ilan['ornek'])) sakaHata(503, 'Başvuru için veritabanı bağlantısı gerekiyor.');
    require_once __DIR__.'/oturum.php';
    require_once __DIR__.'/basvurular/kaydet.php';
    $hata = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $_SESSION['yeni_kod'] = basvuruKaydet($id);
            header('Location: takip.php', true, 303);
            exit;
        } catch (DomainException $e) {
            http_response_code(422);
            $hata = $e->getMessage();
        } catch (Throwable $e) {
            sakaHata(503, 'Başvuru kaydedilemedi. Lütfen daha sonra tekrar deneyin.');
        }
    }
    $_SESSION['form'][$id] ??= bin2hex(random_bytes(16));
}
$baslik = $ilan['baslik'].($form ? ' · Başvuru' : '');
$gorunum = __DIR__.'/views/'.$sayfa.'/index.php';
require __DIR__.'/views/header.php';
// Baran’ın görünümü geldiğinde geçici önizleme yerine onu kullan.
if (is_file($gorunum)) {
    require $gorunum;
} else {
    require __DIR__.'/views/ilan-onizleme.php';
}
require __DIR__.'/views/footer.php';
