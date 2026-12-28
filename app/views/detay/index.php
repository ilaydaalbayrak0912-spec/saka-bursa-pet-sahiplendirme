<?php
require_once __DIR__.'/../../icerik.php';
$profil = empty($ilan['fotograf']) ? sakaBolumler('hayvanlar')[$ilan['baslik']] ?? [] : [];
$bilgiler = sakaAlanlar($profil);
$turText = turAdi($ilan['tur']);
$cinsiyetText = cinsiyetAdi($ilan['cinsiyet']);
$cinsText = $ilan['cins'] ?: 'Belirtilmedi';
$yasText = $ilan['yas'] ?: 'Belirtilmedi';
$ilceText = $ilan['ilce'] ?: 'Belirtilmedi';
$durum = $ilan['durum'];
?>
<main class="wrap saka-detay">
    <a href="./#ilanlar" class="saka-detay-geri">← İlanlara geri dön</a>

    <section class="saka-detay-kart" aria-label="Hayvan detay bilgileri">
        <div class="saka-detay-gorsel">
            <?php sakaFoto($ilan, true); ?>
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
                    <a href="basvuru.php?ilan_id=<?php echo (int)$ilan['id']; ?>" class="saka-detay-buton">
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
        <p class="saka-detay-metin"><?= nl2br(metin($ilan['aciklama'])) ?></p>
        <?php if (isset($bilgiler['Karakter'])): ?>
            <details>
                <summary>Karakter ve bakım bilgileri</summary>
                <p><?= metin($profil[array_key_last($profil)]) ?></p>
                <ul>
                    <?php foreach (['Karakter','Aşı','Kısırlaştırma','Özel bakım ihtiyacı'] as $alan):
                        if (($bilgiler[$alan] ?? 'Belirtilmedi') === 'Belirtilmedi') continue; ?>
                        <li><strong><?= metin($alan) ?></strong> · <?= metin($bilgiler[$alan]) ?></li>
                    <?php endforeach ?>
                </ul>
            </details>
        <?php endif ?>
    </section>
</main>
