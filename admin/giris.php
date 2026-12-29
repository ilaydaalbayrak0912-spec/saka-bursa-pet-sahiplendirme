<?php
require_once __DIR__.'/../app/oturum.php';
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    istekKontrol();
    try {
        $q = sakaDb()->prepare("SELECT id, sifre FROM kullanicilar WHERE eposta=? AND rol='admin'");
        $q->execute([sakaPost('eposta')]);
        $hesap = $q->fetch();
    } catch (Throwable $e) {
        http_response_code(503);
        $hesap = false;
        $hata = 'Yönetim veritabanına ulaşılamadı. Lütfen kurulumu kontrol edin.';
    }
    if ($hesap && is_string($_POST['sifre'] ?? null) && password_verify($_POST['sifre'], $hesap['sifre'])) {
        session_regenerate_id(true);
        $_SESSION = ['admin_id'=>(int)$hesap['id'], 'son'=>time(), 'csrf'=>bin2hex(random_bytes(32))];
        header('Location: panel.php', true, 303);
        exit;
    }
    if (!$hata) $hata = 'E-posta veya şifre hatalı.';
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
    button { width: 100%; margin-top: 20px; padding: 11px; background: #185b49; color: #fff; border: 0; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; }
    button:hover { background: #123f35; }
    .alert { padding: 10px 12px; border-radius: 8px; font-size: 14px; margin-bottom: 14px; }
    .alert-info { background: #e0f2fe; color: #075985; }
    .alert-err { background: #fee2e2; color: #991b1b; }
    .back { text-align: center; margin-top: 16px; font-size: 14px; }
    .back a { color: #185b49; text-decoration: none; }
  </style>
</head>
<body>
  <div class="card">
    <h1>Saka · Yönetici girişi</h1>
    <?php if ($hata !== ''): ?>
      <div class="alert alert-err"><?= htmlspecialchars($hata) ?></div>
    <?php endif; ?>

    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf'] ?>">
      <label for="eposta">E-posta</label>
      <input type="email" id="eposta" name="eposta" required autocomplete="username">

      <label for="sifre">Şifre</label>
      <input type="password" id="sifre" name="sifre" required autocomplete="current-password">

      <button type="submit">Giriş yap</button>
    </form>

    <div class="back"><a href="../index.php">← Ana sayfaya dön</a></div>
  </div>
</body>
</html>
