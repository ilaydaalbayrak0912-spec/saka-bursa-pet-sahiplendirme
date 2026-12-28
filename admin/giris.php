<?php
session_start();

$db = require __DIR__ . '/../config/database.local.php';
$dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset=utf8mb4";
$pdo = new PDO($dsn, $db['user'], $db['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

function e($str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

if (!empty($_SESSION['admin_id'])) {
    header('Location: panel.php');
    exit;
}

if (empty($_SESSION['login_csrf'])) {
    $_SESSION['login_csrf'] = bin2hex(random_bytes(32));
}

$adminSayisi = (int)$pdo->query("SELECT COUNT(*) FROM kullanicilar WHERE rol = 'admin'")->fetchColumn();
$ilkKurulum = ($adminSayisi === 0);
$hata = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gelenToken = $_POST['csrf_token'] ?? '';

    if ($gelenToken === '' or !hash_equals($_SESSION['login_csrf'], $gelenToken)) {
        $hata = 'Güvenlik doğrulaması başarısız.';
    } else {
        $eposta = trim($_POST['eposta'] ?? '');
        $sifre  = $_POST['sifre'] ?? '';

        if ($ilkKurulum) {
            $adSoyad = trim($_POST['ad_soyad'] ?? '');

            if ($adSoyad === '') {
                $hata = 'Ad soyad alanı boş bırakılamaz.';
            } elseif (!filter_var($eposta, FILTER_VALIDATE_EMAIL)) {
                $hata = 'Geçerli bir e-posta adresi girin.';
            } elseif (strlen($sifre) < 6) {
                $hata = 'Şifre en az 6 karakter olmalıdır.';
            } else {
                $hash = password_hash($sifre, PASSWORD_DEFAULT);
                $ekle = $pdo->prepare("INSERT INTO kullanicilar (ad_soyad, eposta, sifre, rol) VALUES (?, ?, ?, 'admin')");
                $ekle->execute([$adSoyad, $eposta, $hash]);

                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int)$pdo->lastInsertId();
                $_SESSION['admin_ad'] = $adSoyad;
                $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
                header('Location: panel.php');
                exit;
            }
        } else {
            $stmt = $pdo->prepare("SELECT id, ad_soyad, sifre FROM kullanicilar WHERE eposta = ? AND rol = 'admin'");
            $stmt->execute([$eposta]);
            $yonetici = $stmt->fetch();

            if ($yonetici and password_verify($sifre, $yonetici['sifre'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int)$yonetici['id'];
                $_SESSION['admin_ad'] = $yonetici['ad_soyad'];
                $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
                header('Location: panel.php');
                exit;
            }

            $hata = 'E-posta veya şifre hatalı.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Yönetici Girişi - Saka Bursa</title>
  <style>
    body { font-family: system-ui, -apple-system, sans-serif; background: #f4f6f8; margin: 0; padding: 20px; color: #222; }
    .card { max-width: 420px; margin: 60px auto; background: #fff; padding: 28px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,.08); }
    h1 { margin-top: 0; font-size: 22px; }
    label { display: block; margin-top: 14px; font-weight: 600; font-size: 14px; }
    input { width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; font-size: 14px; }
    button { width: 100%; margin-top: 20px; padding: 11px; background: #2563eb; color: #fff; border: 0; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; }
    button:hover { background: #1d4ed8; }
    .alert { padding: 10px 12px; border-radius: 8px; font-size: 14px; margin-bottom: 14px; }
    .alert-info { background: #e0f2fe; color: #075985; }
    .alert-err { background: #fee2e2; color: #991b1b; }
    .back { text-align: center; margin-top: 16px; font-size: 14px; }
    .back a { color: #2563eb; text-decoration: none; }
  </style>
</head>
<body>
  <div class="card">
    <h1><?= $ilkKurulum ? 'İlk Yönetici Hesabını Oluştur' : 'Yönetici Girişi' ?></h1>

    <?php if ($ilkKurulum): ?>
      <div class="alert alert-info">Henüz yönetici hesabı yok. Tek seferlik olarak kendi admin hesabını oluştur.</div>
    <?php endif; ?>

    <?php if ($hata !== ''): ?>
      <div class="alert alert-err"><?= e($hata) ?></div>
    <?php endif; ?>

    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= e($_SESSION['login_csrf']) ?>">

      <?php if ($ilkKurulum): ?>
        <label for="ad_soyad">Ad Soyad</label>
        <input type="text" id="ad_soyad" name="ad_soyad" required placeholder="Örn: Abdulkadir">
      <?php endif; ?>

      <label for="eposta">E-posta</label>
      <input type="email" id="eposta" name="eposta" required placeholder="admin@saka.com">

      <label for="sifre">Şifre</label>
      <input type="password" id="sifre" name="sifre" required <?= $ilkKurulum ? 'minlength="6"' : '' ?>>

      <button type="submit"><?= $ilkKurulum ? 'Hesabı Oluştur ve Panele Gir' : 'Giriş Yap' ?></button>
    </form>

    <div class="back"><a href="../index.php">← Ana sayfaya dön</a></div>
  </div>
</body>
</html>