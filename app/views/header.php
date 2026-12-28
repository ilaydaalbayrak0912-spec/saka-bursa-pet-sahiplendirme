<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($baslik) ? htmlspecialchars($baslik, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8")." · " : "" ?>Saka – Bursa Pet Sahiplendirme</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <?php if (isset($sayfa) && in_array($sayfa, ['detay','form'], true) && is_file(__DIR__.'/../../public/assets/css/'.$sayfa.'.css')): ?>
        <link rel="stylesheet" href="assets/css/<?= $sayfa ?>.css">
    <?php endif ?>
    <script src="assets/js/main.js" defer></script>
</head>
<body>
<header class="bar wrap">
    <a class="logo" href="./" aria-label="Saka ana sayfa">
        <svg width="39" height="40" viewBox="0 0 40 40" fill="currentColor" aria-hidden="true">
            <ellipse cx="6" cy="17" rx="4" ry="5"/><ellipse cx="15" cy="9" rx="4" ry="6"/>
            <ellipse cx="26" cy="9" rx="4" ry="6"/><ellipse cx="35" cy="17" rx="4" ry="5"/>
            <path d="M7 30Q20 5 33 30Q36 41 20 35Q4 41 7 30"/>
        </svg>Saka
    </a>
    <nav><a href="./#ilanlar">İlanlar</a><a href="./#surec">Nasıl sahiplenirim?</a><a href="./#hakkimizda">Hakkımızda</a><a href="./#sorular">SSS</a><a href="takip.php">Başvuru takibi</a></nav>
</header>
