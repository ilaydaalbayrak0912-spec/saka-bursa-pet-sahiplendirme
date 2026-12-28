<?php
declare(strict_types=1);
// Eski taslaklar doğrudan web isteği kabul etmez. İşlemler admin/panel.php içinde.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../database.php';

$pdo = sakaDb();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: listele.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $baslik = trim($_POST['baslik'] ?? '');
    $tur = $_POST['tur'] ?? 'kedi';
    $cins = trim($_POST['cins'] ?? '') ?: null;
    $yas = trim($_POST['yas'] ?? '') ?: null;
    $cinsiyet = $_POST['cinsiyet'] ?? 'bilinmiyor';
    $ilce = trim($_POST['ilce'] ?? '');
    $aciklama = trim($_POST['aciklama'] ?? '');
    $durum = $_POST['durum'] ?? 'aktif';
    $fotograf = trim($_POST['fotograf'] ?? '') ?: null;

    $sql = "UPDATE ilanlar
            SET baslik = ?, tur = ?, cins = ?, yas = ?, cinsiyet = ?, ilce = ?, aciklama = ?, fotograf = ?, durum = ?
            WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$baslik, $tur, $cins, $yas, $cinsiyet, $ilce, $aciklama, $fotograf, $durum, $id]);

    header("Location: listele.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM ilanlar WHERE id = ?");
$stmt->execute([$id]);
$ilan = $stmt->fetch();

if (!$ilan) {
    header("Location: listele.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İlan Düzenle</title>
</head>
<body>
    <h1>İlan Düzenle</h1>
    <form method="POST">
        <p>
            <label>Başlık:</label><br>
            <input type="text" name="baslik" value="<?= htmlspecialchars($ilan['baslik']) ?>" required>
        </p>
        <p>
            <label>Tür:</label><br>
            <select name="tur" required>
                <option value="kedi" <?= $ilan['tur'] === 'kedi' ? 'selected' : '' ?>>Kedi</option>
                <option value="kopek" <?= $ilan['tur'] === 'kopek' ? 'selected' : '' ?>>Köpek</option>
                <option value="kus" <?= $ilan['tur'] === 'kus' ? 'selected' : '' ?>>Kuş</option>
                <option value="diger" <?= $ilan['tur'] === 'diger' ? 'selected' : '' ?>>Diğer</option>
            </select>
        </p>
        <p>
            <label>Cins:</label><br>
            <input type="text" name="cins" value="<?= htmlspecialchars($ilan['cins'] ?? '') ?>">
        </p>
        <p>
            <label>Yaş:</label><br>
            <input type="text" name="yas" value="<?= htmlspecialchars($ilan['yas'] ?? '') ?>">
        </p>
        <p>
            <label>Cinsiyet:</label><br>
            <select name="cinsiyet">
                <option value="bilinmiyor" <?= $ilan['cinsiyet'] === 'bilinmiyor' ? 'selected' : '' ?>>Bilinmiyor</option>
                <option value="disi" <?= $ilan['cinsiyet'] === 'disi' ? 'selected' : '' ?>>Dişi</option>
                <option value="erkek" <?= $ilan['cinsiyet'] === 'erkek' ? 'selected' : '' ?>>Erkek</option>
            </select>
        </p>
        <p>
            <label>İlçe:</label><br>
            <input type="text" name="ilce" value="<?= htmlspecialchars($ilan['ilce']) ?>" required>
        </p>
        <p>
            <label>Açıklama:</label><br>
            <textarea name="aciklama" rows="5" required><?= htmlspecialchars($ilan['aciklama']) ?></textarea>
        </p>
        <p>
            <label>Fotoğraf URL:</label><br>
            <input type="text" name="fotograf" value="<?= htmlspecialchars($ilan['fotograf'] ?? '') ?>">
        </p>
        <p>
            <label>Durum:</label><br>
            <select name="durum">
                <option value="aktif" <?= $ilan['durum'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="sahiplendirildi" <?= $ilan['durum'] === 'sahiplendirildi' ? 'selected' : '' ?>>Sahiplendirildi</option>
                <option value="pasif" <?= $ilan['durum'] === 'pasif' ? 'selected' : '' ?>>Pasif</option>
            </select>
        </p>
        <button type="submit">Güncelle</button>
        <a href="listele.php">İptal</a>
    </form>
</body>
</html>