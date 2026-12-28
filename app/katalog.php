<?php
declare(strict_types=1);
require_once __DIR__ . '/database.php';

function metin(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function turAdi(string $tur): string
{
    return ['kedi'=>'Kedi', 'kopek'=>'Köpek', 'kus'=>'Kuş', 'diger'=>'Diğer'][$tur] ?? 'Diğer';
}

function cinsiyetAdi(string $cinsiyet): string
{
    return ['disi'=>'Dişi', 'erkek'=>'Erkek'][$cinsiyet] ?? 'Belirtilmedi';
}

// Kurulumu tamamlanmamış yerel kopyalarda yalnızca örnek gezinme.
function sakaKatalog(?int $id = null): array
{
    $yerel = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1','::1'], true);
    if (is_file(__DIR__ . '/../config/database.local.php')) {
        try {
            $sorgu = $id === null
                ? "SELECT * FROM ilanlar WHERE durum = 'aktif' ORDER BY id"
                : 'SELECT * FROM ilanlar WHERE id = ?';
            $stmt = sakaDb()->prepare($sorgu);
            $stmt->execute($id === null ? [] : [$id]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            if ($e->getCode() !== '42S02' || !$yerel) {
                throw $e;
            }
        }
    }
    if (!$yerel) {
        throw new RuntimeException('Katalog kurulmadı');
    }
    $ornekler = require __DIR__ . '/views/anasayfa-ornek.php';
    $liste = [];
    foreach ($ornekler as $i => $o) {
        if ($id !== null && $id !== $i + 1) continue;
        $liste[] = [
            'id'=>$i+1, 'baslik'=>$o['isim'], 'durum'=>'aktif',
            'tur'=>$o['tur'] === 'Kedi' ? 'kedi' : 'kopek',
            'cinsiyet'=>$o['cinsiyet'] === 'Dişi' ? 'disi' : 'erkek',
            'yas'=>$o['yas'], 'cins'=>null, 'ilce'=>null, 'fotograf'=>null,
            'aciklama'=>$o['hikaye'].' '.$o['bilgi'], 'ornek'=>true
        ];
    }
    return $liste;
}

// Yüklenmiş ilan fotoğrafı varsa her zaman ona öncelik ver.
function sakaFotograflar(array $ilan): array
{
    $dosya = trim($ilan['fotograf'] ?? '');
    $klasor = 'assets/images/';
    if (preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D',$dosya) && is_file(__DIR__.'/../storage/'.$dosya)) {
        return ['foto.php?ad='.$dosya];
    }
    if ($dosya !== '') {
        if (!preg_match('~^(?:assets/images/(?:hayvanlar/)?)?[a-zA-Z0-9_-]+[.](?:jpe?g|png|webp)$~iD', $dosya)) {
            return [];
        }
        $adaylar = str_contains($dosya, '/') ? [$dosya] : [$klasor.$dosya, $klasor.'hayvanlar/'.$dosya];
        foreach ($adaylar as $yol) {
            if (!is_file(__DIR__.'/../public/'.$yol)) continue;
            $ikinci = preg_replace('/\.jpg$/i', '-2.jpg', $yol);
            return $ikinci !== $yol && is_file(__DIR__.'/../public/'.$ikinci) ? [$yol, $ikinci] : [$yol];
        }
        return [];
    }
    $ornekler = ['Boncuk'=>'boncuk','Şans'=>'sans','Duman'=>'duman','Fındık'=>'findik',
        'Pamuk'=>'pamuk','Karamel'=>'karamel','Zeytin'=>'zeytin','Paşa'=>'pasa','Limon'=>'limon','Bulut'=>'bulut'];
    $ad = $ornekler[$ilan['baslik']] ?? null;
    if (!$ad) return [];
    $yollar = [$klasor.$ad.'.jpg', $klasor.$ad.'-2.jpg'];
    return array_values(array_filter($yollar, fn($yol) => is_file(__DIR__.'/../public/'.$yol)));
}

function sakaFoto(array $ilan, bool $galeri = false): void
{
    $resimler = sakaFotograflar($ilan);
    if (!$resimler) {
        echo '<div class="photo eksik">Fotoğraf bekleniyor</div>';
        return;
    }
    $ad = metin($ilan['baslik']);
    if (!$galeri || count($resimler) === 1) {
        echo '<img loading="lazy" class="photo" src="'.metin($resimler[0]).'" alt="'.$ad.'">';
        return;
    }
    ?>
    <div class="galeri" role="group" aria-label="<?= $ad ?> fotoğrafları">
        <?php foreach ($resimler as $i => $yol): ?>
            <input type="radio" name="kare" id="kare-<?= $i ?>" <?= $i === 0 ? 'checked' : '' ?>>
            <img class="photo" src="<?= metin($yol) ?>" alt="<?= $ad ?> · <?= $i + 1 ?>. fotoğraf">
            <label for="kare-<?= $i ?>" aria-label="<?= $i + 1 ?>. fotoğrafı göster">
                <img src="<?= metin($yol) ?>" alt="">
            </label>
        <?php endforeach ?>
    </div>
    <?php
}

function sakaHata(int $kod, string $mesaj): void
{
    http_response_code($kod);
    require __DIR__.'/views/header.php';
    echo '<main class="wrap intro"><h2>'.metin($mesaj).'</h2><p><a href="./#ilanlar">İlanlara dön</a></p></main>';
    require __DIR__.'/views/footer.php';
    exit;
}
