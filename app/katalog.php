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

function sakaFoto(array $ilan): void
{
    $ad = $ilan['baslik'];
    $dosya = $ilan['fotograf'] ?? '';
    if (preg_match('~^(?:assets/images/(?:hayvanlar/)?)?[a-zA-Z0-9_-]+[.](?:jpe?g|png|webp)$~iD', $dosya)) {
        $yol = str_contains($dosya, '/') ? $dosya : 'assets/images/hayvanlar/'.$dosya;
        if (is_file(__DIR__.'/../public/'.$yol)) {
            echo '<img class="photo" src="'.metin($yol).'" alt="'.metin($ad).'">';
            return;
        }
    }
    // İlk on örneğin görsel sırası, veritabanı kimliğinden bağımsızdır.
    $resimler = ['Boncuk'=>5,'Şans'=>6,'Duman'=>3,'Fındık'=>4,'Pamuk'=>7,
                 'Karamel'=>2,'Zeytin'=>8,'Paşa'=>9,'Limon'=>1,'Bulut'=>10];
    if (!$dosya && isset($resimler[$ad])) {
        echo '<div class="photo p'.$resimler[$ad].'" role="img" aria-label="'.metin($ad).' için temsili görsel"></div>';
    } else {
        echo '<div class="photo eksik">Fotoğraf bekleniyor</div>';
    }
}

function sakaHata(int $kod, string $mesaj): void
{
    http_response_code($kod);
    require __DIR__.'/views/header.php';
    echo '<main class="wrap intro"><h2>'.metin($mesaj).'</h2><p><a href="./#ilanlar">İlanlara dön</a></p></main>';
    require __DIR__.'/views/footer.php';
    exit;
}
