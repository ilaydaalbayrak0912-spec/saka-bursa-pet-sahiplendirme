<?php
require_once __DIR__.'/../app/katalog.php';
try {
    $ilanlar = sakaKatalog();
} catch (Throwable $e) {
    sakaHata(503, 'İlanlara şu anda ulaşılamıyor.');
}
foreach ($ilanlar as &$kayit) {
    $kayit['tur'] = turAdi($kayit['tur']);
    $kayit['cinsiyet'] = cinsiyetAdi($kayit['cinsiyet']);
}
unset($kayit);
$filtreler = ['tur' => ['Tüm türler','Kedi','Köpek','Kuş','Diğer'], 'cinsiyet' => ['Tüm cinsiyetler','Dişi','Erkek']];
$secim = [];
foreach ($filtreler as $alan => $liste) {
    $deger = $_GET[$alan] ?? '';
    $secim[$alan] = in_array($deger, array_slice($liste, 1), true) ? $deger : '';
}
$sonuc = array_filter($ilanlar, function ($ilan) use ($secim) {
    foreach ($secim as $alan => $deger) {
        if ($deger !== '' && $ilan[$alan] !== $deger) return false;
    }
    return true;
});
require __DIR__ . '/../app/views/header.php';
?>
<main class="wrap home">
    <div class="intro">
        <strong>BURSA · SAHİPLENDİRME</strong>
        <h1>Bir dost, <em>bir yuva.</em></h1>
        <p>Bursa’da yuva bekleyen dostlarla tanış.</p>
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
                <a class="pet-link" href="detay.php?id=<?= (int)$ilan['id'] ?>">
                    <?php sakaFoto($ilan); ?>
                    <div class="info">
                        <h3><?= metin($ilan['baslik']) ?></h3>
                        <span><?= metin(implode(' · ', array_filter([$ilan['tur'], $ilan['cinsiyet'], $ilan['yas']]))) ?></span>
                        <div class="visit"><?= metin($ilan['ilce'] ?: 'Bursa') ?> <b>Tanış →</b></div>
                    </div>
                </a>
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
