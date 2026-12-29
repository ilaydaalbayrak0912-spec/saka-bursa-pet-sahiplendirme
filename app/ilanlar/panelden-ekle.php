<?php
declare(strict_types=1);

// Panelden yeni ilan ekler; hata varsa mesajını, başarılıysa boş metin döndürür.
function sakaIlanEkle(): string
{
    $veri = [];
    foreach (['baslik'=>150,'tur'=>10,'cins'=>100,'yas'=>50,'cinsiyet'=>10,'ilce'=>80,'aciklama'=>2000] as $ad => $uzunluk) {
        $veri[$ad] = is_string($_POST[$ad] ?? null) ? trim($_POST[$ad]) : '';
        if (mb_strlen($veri[$ad]) > $uzunluk) return 'Bir alan çok uzun.';
    }
    if ($veri['baslik'] === '' || $veri['ilce'] === '' || $veri['aciklama'] === ''
        || !in_array($veri['tur'], ['kedi','kopek','kus','diger'], true)
        || !in_array($veri['cinsiyet'], ['disi','erkek','bilinmiyor'], true)) {
        return 'Ad, tür, cinsiyet, ilçe ve açıklama zorunludur.';
    }
    $foto = $_FILES['foto'] ?? null;
    if (!$foto || $foto['error'] !== UPLOAD_ERR_OK || $foto['size'] > 2 * 1024 * 1024) {
        return 'En fazla 2 MB boyutunda bir fotoğraf seçin.';
    }
    $bilgi = @getimagesize($foto['tmp_name']);
    $uzanti = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$bilgi['mime'] ?? ''] ?? null;
    if (!$uzanti) return 'Fotoğraf JPG, PNG veya WebP olmalı.';
    $dosya = 'ilan-'.bin2hex(random_bytes(8)).'.'.$uzanti;
    if (!move_uploaded_file($foto['tmp_name'], __DIR__.'/../../public/assets/images/'.$dosya)) {
        return 'Fotoğraf kaydedilemedi.';
    }
    $veri['fotograf'] = $dosya;
    sakaDb()->prepare('INSERT INTO ilanlar (baslik,tur,cins,yas,cinsiyet,ilce,aciklama,fotograf) VALUES (?,?,?,?,?,?,?,?)')
        ->execute(array_values($veri));
    return '';
}
