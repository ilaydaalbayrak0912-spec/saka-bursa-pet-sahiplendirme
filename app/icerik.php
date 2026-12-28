<?php
// Bölüm başlıkları ve düz metin satırları. HTML olarak yorumlama.
function sakaBolumler(string $dosya): array
{
    $bolumler = [];
    $ad = '';
    foreach (file(__DIR__.'/../content/'.$dosya.'.md', FILE_IGNORE_NEW_LINES) as $satir) {
        $satir = trim($satir);
        if (str_starts_with($satir, '## ')) {
            $ad = trim(substr($satir, 3));
        } elseif ($satir !== '' && !str_starts_with($satir, '#')) {
            $bolumler[$ad][] = preg_replace('/^(?:\d+\.|-)\s+/', '', $satir);
        }
    }
    return $bolumler;
}

function sakaAlanlar(array $satirlar): array
{
    $alanlar = [];
    foreach ($satirlar as $satir) {
        if (str_contains($satir, ':')) {
            [$ad, $deger] = explode(':', str_replace('**', '', $satir), 2);
            $alanlar[trim($ad)] = trim($deger);
        }
    }
    return $alanlar;
}
