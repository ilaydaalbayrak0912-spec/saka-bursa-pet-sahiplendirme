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

$slug = mb_strtolower((string)($ilan['baslik'] ?? ''), 'UTF-8');
$slug = str_replace(
    ['ç', 'ğ', 'ı', 'i̇', 'ö', 'ş', 'ü', ' '],
    ['c', 'g', 'i', 'i', 'o', 's', 'u', '-'],
    $slug
);

$imgBaseUrl = '/saka-bursa-pet-sahiplendirme/public/assets/images/';
$imgBaseDir = __DIR__ . '/../../../public/assets/images/';

$foto1 = !empty($ilan['fotograf'])
    ? ltrim((string)$ilan['fotograf'], '/')
    : $slug . '.jpg';

$fotograflar = [$imgBaseUrl . $foto1];

// Varsa 2. fotoğrafı (-2.jpg) otomatik ekle
$foto2 = $slug . '-2.jpg';
if (is_file($imgBaseDir . $foto2) && $foto2 !== $foto1) {
    $fotograflar[] = $imgBaseUrl . $foto2;
}
?>

<link rel="stylesheet" href="/saka-bursa-pet-sahiplendirme/public/assets/css/detay.css">

<section class="detay-kapsayici">
    <div class="detay-galeri">
        <img id="anaFoto" class="ana-foto" src="<?= $esc($fotograflar[0]) ?>" alt="<?= $esc($ilan['baslik']) ?>" style="width:100%; max-width:450px; height:350px; object-fit:cover; border-radius:12px; display:block;">

        <?php if (count($fotograflar) > 1): ?>
            <div class="kucuk-fotolar" style="display:flex; gap:10px; margin-top:12px;">
                <?php foreach ($fotograflar as $index => $url): ?>
                    <img
                        src="<?= $esc($url) ?>"
                        alt="<?= $esc($ilan['baslik']) ?> - Fotoğraf <?= $index + 1 ?>"
                        onclick="document.getElementById('anaFoto').src = this.src;"
                        style="width:88px; height:88px; object-fit:cover; border-radius:8px; cursor:pointer; border:2px solid #ddd;"
                    >
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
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
