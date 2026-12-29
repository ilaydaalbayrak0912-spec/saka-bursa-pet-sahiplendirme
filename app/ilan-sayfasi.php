<?php
require_once __DIR__.'/katalog.php';
header('Cache-Control: no-store');
$form = $sayfa === 'form';
if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true) && !($form && $_SERVER['REQUEST_METHOD'] === 'POST')) {
    header('Allow: GET, HEAD');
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

$hatalar = [];
if ($form) {
    require_once __DIR__.'/basvurular/kaydet.php';
    sakaOturum();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $hatalar = sakaBasvuruKaydet($id);
        if (!$hatalar) {
            header('Location: basvuru.php?ilan_id='.$id.'&gonderildi=1', true, 303);
            exit;
        }
    }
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
