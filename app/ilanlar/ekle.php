<?php
declare(strict_types=1);
// Eski taslaklar doğrudan web isteği kabul etmez. İşlemler admin/panel.php içinde.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../database.php';

$hata = '';
$baslik = '';
$tur = 'kedi';
$cins = '';
$yas = '';
$cinsiyet = 'bilinmiyor';
$ilce = '';
$aciklama = '';
$durum = 'aktif';
$fotograf = '';

$gecerliTurler = ['kedi', 'kopek', 'kus', 'diger'];
$gecerliCinsiyetler = ['bilinmiyor', 'disi', 'erkek'];
$gecerliDurumlar = ['aktif', 'sahiplendirildi', 'pasif'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $baslik = trim($_POST['baslik'] ?? '');
    $tur = $_POST['tur'] ?? 'kedi';
    $cins = trim($_POST['cins'] ?? '');
    $yas = trim($_POST['yas'] ?? '');
    $cinsiyet = $_POST['cinsiyet'] ?? 'bilinmiyor';
    $ilce = trim($_POST['ilce'] ?? '');
    $aciklama = trim($_POST['aciklama'] ?? '');
    $durum = $_POST['durum'] ?? 'aktif';
    $fotograf = trim($_POST['fotograf'] ?? '');

    if ($baslik === '' || $ilce === '' || $aciklama === '') {
        $hata = 'Başlık, ilçe ve açıklama alanları zorunludur.';
    } elseif (!in_array($tur, $gecerliTurler, true) || !in_array($cinsiyet, $gecerliCinsiyetler, true) || !in_array($durum, $gecerliDurumlar, true)) {
        $hata = 'Geçersiz tür, cinsiyet veya durum değeri seçildi.';
    } else {
        $pdo = sakaDb();
        $sql = "INSERT INTO ilanlar (baslik, tur, cins, yas, cinsiyet, ilce, aciklama, fotograf, durum)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $baslik,
            $tur,
            $cins !== '' ? $cins : null,
            $yas !== '' ? $yas : null,
            $cinsiyet,
            $ilce,
            $aciklama,
            $fotograf !== '' ? $fotograf : null,
            $durum
        ]);

        header("Location: listele.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yeni İlan Ekle</title>
</head>
<body>
    <h1>Yeni İlan Ekle</h1>

    <?php if ($hata !== ''): ?>
        <p style="color: red; font-weight: bold;"><?= htmlspecialchars($hata) ?></p>
    <?php endif; ?>

    <form method="POST">
        <p>
            <label>Başlık:</label><br>
            <input type="text" name="baslik" value="<?= htmlspecialchars($baslik) ?>" required>
        </p>
        <p>
            <label>Tür:</label><br>
            <select name="tur" required>
                <option value="kedi" <?= $tur === 'kedi' ? 'selected' : '' ?>>Kedi</option>
                <option value="kopek" <?= $tur === 'kopek' ? 'selected' : '' ?>>Köpek</option>
                <option value="kus" <?= $tur === 'kus' ? 'selected' : '' ?>>Kuş</option>
                <option value="diger" <?= $tur === 'diger' ? 'selected' : '' ?>>Diğer</option>
            </select>
        </p>
        <p>
            <label>Cins:</label><br>
            <input type="text" name="cins" value="<?= htmlspecialchars($cins) ?>">
        </p>
        <p>
            <label>Yaş:</label><br>
            <input type="text" name="yas" value="<?= htmlspecialchars($yas) ?>">
        </p>
        <p>
            <label>Cinsiyet:</label><br>
            <select name="cinsiyet">
                <option value="bilinmiyor" <?= $cinsiyet === 'bilinmiyor' ? 'selected' : '' ?>>Bilinmiyor</option>
                <option value="disi" <?= $cinsiyet === 'disi' ? 'selected' : '' ?>>Dişi</option>
                <option value="erkek" <?= $cinsiyet === 'erkek' ? 'selected' : '' ?>>Erkek</option>
            </select>
        </p>
        <p>
            <label>İlçe:</label><br>
            <input type="text" name="ilce" value="<?= htmlspecialchars($ilce) ?>" required>
        </p>
        <p>
            <label>Açıklama:</label><br>
            <textarea name="aciklama" rows="5" required><?= htmlspecialchars($aciklama) ?></textarea>
        </p>
        <p>
            <label>Fotoğraf URL:</label><br>
            <input type="text" name="fotograf" value="<?= htmlspecialchars($fotograf) ?>">
        </p>
        <p>
            <label>Durum:</label><br>
            <select name="durum">
                <option value="aktif" <?= $durum === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="sahiplendirildi" <?= $durum === 'sahiplendirildi' ? 'selected' : '' ?>>Sahiplendirildi</option>
                <option value="pasif" <?= $durum === 'pasif' ? 'selected' : '' ?>>Pasif</option>
            </select>
        </p>
        <button type="submit">Kaydet</button>
        <a href="listele.php">İptal</a>
    </form>
</body>
</html>