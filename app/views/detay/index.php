<?php
// Geçici önizleme verisi (Eymen'in örnek 01 Boncuk ilanı)
// Gerçek akışta Semiha'nın veritabanından dinamik gelecek.
$ilan = [
    'id'       => isset($_GET['id']) ? (int)$_GET['id'] : 1,
    'baslik'   => 'Boncuk',
    'tur'      => 'kedi',
    'cins'     => 'Tekir melezi',
    'yas'      => '1 yaş',
    'cinsiyet' => 'disi',
    'ilce'     => '', // Henüz netleşmedi / Belirtilmedi
    'aciklama' => 'Meraklı ve oyuncu Boncuk, pencere kenarında uyuyabileceği sıcak bir yuva arıyor.',
    'fotograf' => '', // Eymen public/assets/images/ içine yüklediğinde eklenecek
    'durum'    => 'aktif' // aktif, sahiplendirildi, pasif
];

$turEtiketleri = [
    'kedi'  => 'Kedi',
    'kopek' => 'Köpek',
    'kus'   => 'Kuş',
    'diger' => 'Diğer'
];

$cinsiyetEtiketleri = [
    'disi'       => 'Dişi',
    'erkek'      => 'Erkek',
    'bilinmiyor' => 'Belirtilmedi'
];

$turText      = $turEtiketleri[$ilan['tur']] ?? 'Belirtilmedi';
$cinsiyetText = $cinsiyetEtiketleri[$ilan['cinsiyet']] ?? 'Belirtilmedi';
$cinsText     = $ilan['cins'] !== '' ? $ilan['cins'] : 'Belirtilmedi';
$yasText      = $ilan['yas'] !== '' ? $ilan['yas'] : 'Belirtilmedi';
$ilceText     = $ilan['ilce'] !== '' ? $ilan['ilce'] : 'Belirtilmedi';

$durum = $ilan['durum'];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($ilan['baslik']); ?> | Saka – Bursa Pet Sahiplendirme</title>
    <link rel="stylesheet" href="../../../public/assets/css/detay.css">
</head>
<body style="margin:0; background:#FFFCF6;">

<main class="wrap saka-detay">
    <a href="./#ilanlar" class="saka-detay-geri">← İlanlara geri dön</a>

    <section class="saka-detay-kart" aria-label="Hayvan detay bilgileri">
        <div class="saka-detay-gorsel">
            <?php if (!empty($ilan['fotograf'])): ?>
                <img
                    src="<?php echo htmlspecialchars($ilan['fotograf']); ?>"
                    alt="<?php echo htmlspecialchars($ilan['baslik'] . ' - ' . $turText); ?>"
                >
            <?php else: ?>
                <div class="saka-detay-gorsel-yok">
                    Fotoğraf henüz eklenmedi
                </div>
            <?php endif; ?>
        </div>

        <div class="saka-detay-bilgi">
            <div>
                <?php if ($durum === 'aktif'): ?>
                    <span class="saka-detay-durum saka-detay-durum--aktif">Yuva arıyor</span>
                <?php elseif ($durum === 'sahiplendirildi'): ?>
                    <span class="saka-detay-durum saka-detay-durum--sahiplendirildi">Yuvasını buldu</span>
                <?php else: ?>
                    <span class="saka-detay-durum saka-detay-durum--pasif">İlan yayında değil</span>
                <?php endif; ?>

                <h1 class="saka-detay-baslik"><?php echo htmlspecialchars($ilan['baslik']); ?></h1>
                <p class="saka-detay-alt-ozet">
                    <?php echo htmlspecialchars($turText . ' · ' . $cinsText . ' · ' . $cinsiyetText . ' · ' . $yasText); ?>
                </p>

                <div class="saka-detay-bilgi-izgara">
                    <div class="saka-detay-bilgi-kutu">
                        <span class="saka-detay-etiket">Tür</span>
                        <strong class="saka-detay-deger"><?php echo htmlspecialchars($turText); ?></strong>
                    </div>
                    <div class="saka-detay-bilgi-kutu">
                        <span class="saka-detay-etiket">Cins</span>
                        <strong class="saka-detay-deger"><?php echo htmlspecialchars($cinsText); ?></strong>
                    </div>
                    <div class="saka-detay-bilgi-kutu">
                        <span class="saka-detay-etiket">Yaş</span>
                        <strong class="saka-detay-deger"><?php echo htmlspecialchars($yasText); ?></strong>
                    </div>
                    <div class="saka-detay-bilgi-kutu">
                        <span class="saka-detay-etiket">Cinsiyet</span>
                        <strong class="saka-detay-deger"><?php echo htmlspecialchars($cinsiyetText); ?></strong>
                    </div>
                    <div class="saka-detay-bilgi-kutu">
                        <span class="saka-detay-etiket">İlçe</span>
                        <strong class="saka-detay-deger"><?php echo htmlspecialchars($ilceText); ?></strong>
                    </div>
                </div>
            </div>

            <div>
                <?php if ($durum === 'aktif'): ?>
                    <a href="../form/index.php?ilan_id=<?php echo (int)$ilan['id']; ?>" class="saka-detay-buton">
                        Sahiplenmek istiyorum
                    </a>
                <?php elseif ($durum === 'sahiplendirildi'): ?>
                    <p class="saka-detay-uyari">Yuvasını buldu. Bu ilan için yeni başvuru alınmamaktadır.</p>
                <?php else: ?>
                    <p class="saka-detay-uyari">İlan yayında değil.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="saka-detay-aciklama">
        <h2 class="saka-detay-bolum-baslik"><?php echo htmlspecialchars($ilan['baslik']); ?> hakkında</h2>
        <p class="saka-detay-metin">
            <?php echo !empty($ilan['aciklama']) ? nl2br(htmlspecialchars($ilan['aciklama'])) : 'Bu ilan için henüz açıklama eklenmedi.'; ?>
        </p>
    </section>
</main>

</body>
</html>
