<?php
// $ilan değişkeni ilan-sayfasi.php üzerinden veritabanından gelir.
$esc = static fn($v): string => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');

$ilanId = (int)($ilan['id'] ?? 0);
$cinsiyetMap = [
    'disi'       => 'Dişi',
    'erkek'      => 'Erkek',
    'bilinmiyor' => 'Belirtilmemiş',
];
$turMap = [
    'kedi'  => 'Kedi',
    'kopek' => 'Köpek',
    'kus'   => 'Kuş',
    'diger' => 'Diğer',
];
$cinsiyet = $cinsiyetMap[$ilan['cinsiyet'] ?? 'bilinmiyor'] ?? 'Belirtilmemiş';
$tur = $turMap[$ilan['tur'] ?? ''] ?? ucfirst((string)($ilan['tur'] ?? ''));

$foto = !empty($ilan['fotograf'])
    ? '/saka-bursa-pet-sahiplendirme/public/assets/images/' . ltrim((string)$ilan['fotograf'], '/')
    : '/saka-bursa-pet-sahiplendirme/public/assets/images/placeholder.jpg';
?>

<link rel="stylesheet" href="/saka-bursa-pet-sahiplendirme/app/views/detay/detay.css">

<section class="detay-kapsayici">
    <div class="detay-galeri">
        <img id="anaFoto" class="ana-foto" src="<?= $esc($foto) ?>" alt="<?= $esc($ilan['baslik']) ?>">
    </div>

    <div class="detay-bilgi">
        <h1><?= $esc($ilan['baslik']) ?></h1>
        <p class="detay-aciklama"><?= nl2br($esc($ilan['aciklama'])) ?></p>

        <ul class="detay-liste">
            <li><strong>Tür:</strong> <?= $esc($cinsiyet) ?> <?= $esc($tur) ?></li>
            <?php if (!empty($ilan['cins'])): ?>
                <li><strong>Cins:</strong> <?= $esc($ilan['cins']) ?></li>
            <?php endif; ?>
            <?php if (!empty($ilan['yas'])): ?>
                <li><strong>Yaş:</strong> <?= $esc($ilan['yas']) ?></li>
            <?php endif; ?>
            <li><strong>Bursa İlçesi:</strong> <?= $esc($ilan['ilce']) ?></li>
            <li><strong>Durum:</strong> <?= $ilan['durum'] === 'aktif' ? 'Aktif (Yuva Arıyor)' : $esc($ilan['durum']) ?></li>
        </ul>

        <div class="detay-butonlar">
            <a class="btn-basvur" href="basvuru.php?ilan_id=<?= $ilanId ?>">Sahiplenme Başvurusu Yap</a>
            <a class="btn-geri" href="index.php">← İlanlara Dön</a>
        </div>
    </div>
</section>
