<?php
$ilanlar = require __DIR__ . '/../app/views/anasayfa-ornek.php';
$filtreler = ['tur' => ['Tüm türler','Kedi','Köpek'], 'cinsiyet' => ['Tüm cinsiyetler','Dişi','Erkek']];
$secim = [];
foreach ($filtreler as $alan => $liste) {
    $deger = $_GET[$alan] ?? '';
    $secim[$alan] = in_array($deger, array_slice($liste, 1), true) ? $deger : '';
}
$sonuc = array_filter($ilanlar, function ($ilan) use ($secim) {
    foreach ($secim as $alan => $deger) {
        if ($deger !== '' && $ilan[$alan] !== $deger) return false;
    }
    return $ilan['durum'] === 'Yuva arıyor';
});
function metin($s) {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
require __DIR__ . '/../app/views/header.php';
?>
<main class="wrap home">
    <div class="intro">
        <strong>BURSA · SAHİPLENDİRME</strong>
        <h1>Bir dost, <em>bir yuva.</em></h1>
        <p>Bursa’daki barınaklarda yuva bekleyen kediler ve köpeklerle tanış.</p>
    </div>
    <section id="ilanlar">
        <div class="tools">
            <h2>Yuva arayanlar <small><?= count($sonuc) ?></small></h2>
            <form method="get" action="#ilanlar">
                <?php foreach ($filtreler as $alan => $liste): ?>
                <select name="<?= $alan ?>" aria-label="<?= $alan === 'tur' ? 'Tür' : 'Cinsiyet' ?>">
                    <?php foreach ($liste as $i => $ad): ?>
                    <option value="<?= $i ? $ad : '' ?>" <?= $secim[$alan] === $ad ? 'selected' : '' ?>><?= $ad ?></option>
                    <?php endforeach ?>
                </select>
                <?php endforeach ?>
                <button>Filtrele</button>
                <?php if (array_filter($secim)): ?><a href="./#ilanlar">Temizle</a><?php endif ?>
            </form>
        </div>
        <p class="notice">Örnek ilanlar · Görseller temsilidir. Başvurular henüz açılmadı.</p>
        <div class="pets">
            <?php foreach ($sonuc as $ilan): ?>
            <article>
                <div aria-hidden="true" class="photo p<?= (int)$ilan['resim'] ?>"></div>
                <div class="info">
                    <h3><?= metin($ilan['isim']) ?></h3>
                    <span><?= metin($ilan['tur'].' · '.$ilan['cinsiyet'].' · '.$ilan['yas']) ?></span>
                    <details>
                        <summary>Tanışalım</summary>
                        <p><?= metin($ilan['hikaye']) ?></p>
                        <small><?= metin($ilan['bilgi']) ?></small>
                    </details>
                </div>
            </article>
            <?php endforeach ?>
        </div>
        <?php if (!$sonuc): ?><p>Bu seçimle eşleşen ilan yok. <a href="./#ilanlar">Tüm ilanları gör</a></p><?php endif ?>
    </section>
    <section id="surec">
        <h2>Nasıl sahiplenirim?</h2>
        <ol>
            <li>Yaşam düzenine uygun bir dost seç.</li>
            <li>Başvurular açıldığında ilan sayfasındaki formu doldur.</li>
            <li>Barınak ekibi başvurunu inceler. Onaylanırsa teslim için seninle iletişime geçer.</li>
        </ol>
    </section>
</main>
<?php require __DIR__ . '/../app/views/footer.php'; ?>
