<?php
require_once __DIR__.'/../app/katalog.php';
require_once __DIR__.'/../app/icerik.php';
$baslik = 'Sahiplendirme Başvurusu Aydınlatma Metni';
$alanlar = sakaAlanlar(sakaBolumler('aydinlatma-metni')[''] ?? []);
require __DIR__.'/../app/views/header.php';
?>
<main class="wrap aydinlatma">
    <h1><?= metin($baslik) ?></h1>
    <p>Üniversite projesi için hazırlanan taslak metindir. Form veritabanına kaydedilir. Test sırasında yalnızca örnek bilgi girin.</p>
    <?php foreach ($alanlar as $ad => $deger): ?>
        <h2><?= metin($ad) ?></h2>
        <p><?= metin($deger) ?></p>
    <?php endforeach ?>
</main>
<?php require __DIR__.'/../app/views/footer.php'; ?>
