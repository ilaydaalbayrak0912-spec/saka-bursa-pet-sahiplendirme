<?php
declare(strict_types=1);
require_once __DIR__ . '/../database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = sakaDb();
    $baslik = trim($_POST['baslik'] ?? '');
    $tur = $_POST['tur'] ?? 'kedi';
    $cins = trim($_POST['cins'] ?? '') ?: null;
    $yas = trim($_POST['yas'] ?? '') ?: null;
    $cinsiyet = $_POST['cinsiyet'] ?? 'bilinmiyor';
    $ilce = trim($_POST['ilce'] ?? '');
    $aciklama = trim($_POST['aciklama'] ?? '');
    $durum = $_POST['durum'] ?? 'aktif';
    $fotograf = trim($_POST['fotograf'] ?? '') ?: null;

    $sql = "INSERT INTO ilanlar (baslik, tur, cins, yas, cinsiyet, ilce, aciklama, fotograf, durum)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$baslik, $tur, $cins, $yas, $cinsiyet, $ilce, $aciklama, $fotograf, $durum]);

    header("Location: listele.php");
    exit;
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
    <form method="POST">
        <p>
            <label>Başlık:</label><br>
            <input type="text" name="baslik" required>
        </p>
        <p>
            <label>Tür:</label><br>
            <select name="tur" required>
                <option value="kedi">Kedi</option>
                <option value="kopek">Köpek</option>
                <option value="kus">Kuş</option>
                <option value="diger">Diğer</option>
            </select>
        </p>
        <p>
            <label>Cins:</label><br>
            <input type="text" name="cins">
        </p>
        <p>
            <label>Yaş:</label><br>
            <input type="text" name="yas">
        </p>
        <p>
            <label>Cinsiyet:</label><br>
            <select name="cinsiyet">
                <option value="bilinmiyor">Bilinmiyor</option>
                <option value="disi">Dişi</option>
                <option value="erkek">Erkek</option>
            </select>
        </p>
        <p>
            <label>İlçe:</label><br>
            <input type="text" name="ilce" required>
        </p>
        <p>
            <label>Açıklama:</label><br>
            <textarea name="aciklama" rows="5" required></textarea>
        </p>
        <p>
            <label>Fotoğraf URL:</label><br>
            <input type="text" name="fotograf">
        </p>
        <p>
            <label>Durum:</label><br>
            <select name="durum">
                <option value="aktif">Aktif</option>
                <option value="sahiplendirildi">Sahiplendirildi</option>
                <option value="pasif">Pasif</option>
            </select>
        </p>
        <button type="submit">Kaydet</button>
        <a href="listele.php">İptal</a>
    </form>
</body>
</html>