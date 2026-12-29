<?php
// $ilan değişkeni app/ilan-sayfasi.php üzerinden gelir.
$id = (int)$ilan['id'];
$bilgiler = array_filter([
    'Tür' => turAdi($ilan['tur']),
    'Cinsiyet' => cinsiyetAdi($ilan['cinsiyet']),
    'Cins' => $ilan['cins'],
    'Yaş' => $ilan['yas'],
    'İlçe' => $ilan['ilce'],
]);
?>
<main class="saka-detay">
    <a class="saka-detay-geri" href="./#ilanlar">← İlanlara dön</a>

    <div class="saka-detay-kart">
        <div class="saka-detay-gorsel"><?php sakaFoto($ilan, true); ?></div>

        <section class="saka-detay-bilgi">
            <div>
                <span class="saka-detay-durum saka-detay-durum--aktif">Yuva arıyor</span>
                <h1 class="saka-detay-baslik"><?= metin($ilan['baslik']) ?></h1>
                <div class="saka-detay-bilgi-izgara">
                    <?php foreach ($bilgiler as $etiket => $deger): ?>
                        <div class="saka-detay-bilgi-kutu">
                            <span class="saka-detay-etiket"><?= metin($etiket) ?></span>
                            <span class="saka-detay-deger"><?= metin($deger) ?></span>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
            <a class="saka-detay-buton" href="basvuru.php?ilan_id=<?= $id ?>">Sahiplenme başvurusu yap</a>
        </section>
    </div>

    <div class="saka-detay-aciklama">
        <h2 class="saka-detay-bolum-baslik"><?= metin($ilan['baslik']) ?> hakkında</h2>
        <p class="saka-detay-metin"><?= nl2br(metin($ilan['aciklama'])) ?></p>
    </div>
</main>
