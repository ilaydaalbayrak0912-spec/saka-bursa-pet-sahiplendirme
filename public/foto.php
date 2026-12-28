<?php
$ad = $_GET['ad'] ?? '';
if (!is_string($ad) || !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D',$ad,$m)
    || !is_file($dosya = __DIR__.'/../storage/'.$ad)) {
    http_response_code(404);
    exit;
}
header('Content-Type: image/'.($m[1] === 'jpg' ? 'jpeg' : $m[1]));
header('X-Content-Type-Options: nosniff');
readfile($dosya);
