<?php
require_once __DIR__.'/../app/katalog.php';
require_once __DIR__.'/../app/icerik.php';
$metinler = sakaBolumler('site-metinleri');
$barinak = sakaAlanlar(sakaBolumler('barinak-bilgileri')[''] ?? []);
try {
    $ilanlar = sakaKatalog();
} catch (Throwable $e) {
    sakaHata(503, 'İlanlara şu anda ulaşılamıyor.');
}
// Yaş alanı metin olarak geliyor. Anlaşılmayan değerleri tahmin etme.
function yasGrubu(?string $yas): string
{
    if (!preg_match('/^(\d+)\s*(ay|aylık|yaş|yaşında)$/iu', trim($yas ?? ''), $eslesme)) {
        return 'Belirtilmedi';
    }
    $ay = (int)$eslesme[1] * (str_starts_with(strtolower($eslesme[2]), 'ay') ? 1 : 12);
    return match (true) {
        $ay < 12 => '1 yaş altı',
        $ay < 48 => '1–3 yaş',
        $ay < 84 => '4–6 yaş',
        default => '7 yaş ve üstü'
    };
}

foreach ($ilanlar as &$kayit) {
    $kayit['yas_grubu'] = yasGrubu($kayit['yas']);
    $kayit['ilce'] = trim($kayit['ilce'] ?? '');
    $kayit['tur'] = turAdi($kayit['tur']);
    $kayit['cinsiyet'] = cinsiyetAdi($kayit['cinsiyet']);
}
unset($kayit);
$ilceler = array_unique(array_filter(array_column($ilanlar, 'ilce')));
sort($ilceler, SORT_STRING);
$filtreler = [
    'tur' => ['Tür','Kedi','Köpek','Kuş','Diğer'],
    'cinsiyet' => ['Cinsiyet','Dişi','Erkek','Belirtilmedi'],
    'ilce' => ['İlçe', ...$ilceler],
    'yas_grubu' => ['Yaş','1 yaş altı','1–3 yaş','4–6 yaş','7 yaş ve üstü','Belirtilmedi']
];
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
    <div class="welcome">
        <div class="welcome-copy">
            <strong>BURSA · SAHİPLENDİRME</strong>
            <h1>Bir dost,<br><em>bir yuva.</em></h1>
            <p><?= metin($metinler['Ana sayfa sloganları'][1] ?? 'Bursa’da yuva bekleyen dostlarla tanış.') ?></p>
            <a class="action" href="#ilanlar">İlanları keşfet <span aria-hidden="true">↓</span></a>
        </div>
        <div class="welcome-art" aria-hidden="true">
            <img src="assets/images/dostlar.png" width="1536" height="1024" alt="" fetchpriority="high">
            <svg viewBox="0 0 80 76" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round">
                <path d="M43 66C-18 31 18 2 34 31C41 -9 91 8 43 66Z"/>
            </svg>
        </div>
    </div>
    <section id="ilanlar">
        <div class="tools">
            <div class="tools-title">
                <h2>Yuva arayanlar <small><?= count($sonuc) ?></small></h2>
                <?php if (array_filter($secim)): ?><a href="./#ilanlar">Filtreleri temizle</a><?php endif ?>
            </div>
            <form method="get" action="#ilanlar">
                <?php foreach ($filtreler as $alan => $liste): ?>
                <label>
                    <?= $liste[0] ?>
                    <select name="<?= $alan ?>">
                        <option value="">Tümü</option>
                        <?php foreach (array_slice($liste, 1) as $ad): ?>
                        <option value="<?= metin($ad) ?>" <?= $secim[$alan] === $ad ? 'selected' : '' ?>><?= metin($ad) ?></option>
                        <?php endforeach ?>
                    </select>
                </label>
                <?php endforeach ?>
                <button>Filtrele</button>

            </form>
        </div>
        <p class="notice">Örnek ilanlar · Görseller yapay zekâyla oluşturulmuştur. Test için yalnızca örnek bilgiler kullanın.</p>
        <div class="pets">
            <?php foreach ($sonuc as $ilan): ?>
            <article>
                <a class="pet-link" href="detay.php?id=<?= (int)$ilan['id'] ?>">
                    <?php sakaFoto($ilan); ?>
                    <div class="info">
                        <h3><?= metin($ilan['baslik']) ?></h3>
                        <span><?= metin(implode(' · ', array_filter([$ilan['tur'], $ilan['cinsiyet'], $ilan['yas']]))) ?></span>
                        <div class="visit">
                            <span><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10Q20 15 12 22Q4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.7"/></svg><?= metin($ilan['ilce'] ?: 'Bursa') ?></span>
                            <b>Tanış →</b>
                        </div>
                    </div>
                </a>
            </article>
            <?php endforeach ?>
        </div>
        <?php if (!$sonuc): ?><p>Bu filtrelerle eşleşen ilan bulunamadı. <a href="./#ilanlar">Tüm ilanları gör</a></p><?php endif ?>
    </section>
    <section id="surec">
        <h2>Nasıl sahiplenirim?</h2>
        <ol>
            <?php foreach ($metinler['Nasıl sahiplenebilirim?'] ?? [] as $adim): ?>
                <li><?= metin($adim) ?></li>
            <?php endforeach ?>
        </ol>
        <details>
            <summary>Sahiplenmeden önce nelere dikkat etmeliyim?</summary>
            <ul>
                <?php foreach ($metinler['Sahiplenmeden önce dikkat edilmesi gerekenler'] ?? [] as $madde): ?>
                    <li><?= metin($madde) ?></li>
                <?php endforeach ?>
            </ul>
        </details>
        <p class="notice">Başvurunuzun durumunu size verilen takip koduyla öğrenebilirsiniz.</p>
    </section>
    <div class="bilgi-grid">
        <section id="hakkimizda">
            <h2>Hakkımızda</h2>
            <p><?= metin($metinler['Hakkımızda'][0] ?? '') ?></p>
            <aside>
                <strong><?= metin($barinak['Barınak adı'] ?? 'Saka') ?></strong>
                <p><?= metin($barinak['Adres'] ?? '') ?> · <?= metin($barinak['Ziyaret saatleri'] ?? '') ?></p>
                <small>Örnek barınak bilgileri · Üniversite dönem projesi</small>
            </aside>
        </section>
        <section id="sorular">
            <h2>Sıkça sorulan sorular</h2>
            <?php foreach ($metinler['Sıkça sorulan sorular'] ?? [] as $satir):
                if (!preg_match('/^\*\*(.+?)\*\*\s*(.+)$/u', $satir, $eslesme)) continue; ?>
                <details>
                    <summary><?= metin($eslesme[1]) ?></summary>
                    <p><?= metin($eslesme[2]) ?></p>
                </details>
            <?php endforeach ?>
        </section>
    </div>
</main>
<?php require __DIR__ . '/../app/views/footer.php'; ?>
