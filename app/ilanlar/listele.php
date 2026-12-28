<?php
declare(strict_types=1);
// Eski taslaklar doğrudan web isteği kabul etmez. İşlemler admin/panel.php içinde.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../database.php';

$pdo = sakaDb();
$turFiltre = $_GET['tur'] ?? '';
$durumFiltre = $_GET['durum'] ?? '';

$kosullar = [];
$parametreler = [];

if (in_array($turFiltre, ['kedi', 'kopek', 'kus', 'diger'], true)) {
    $kosullar[] = "tur = ?";
    $parametreler[] = $turFiltre;
}
if (in_array($durumFiltre, ['aktif', 'sahiplendirildi', 'pasif'], true)) {
    $kosullar[] = "durum = ?";
    $parametreler[] = $durumFiltre;
}

$sql = "SELECT * FROM ilanlar";
if ($kosullar) {
    $sql .= " WHERE " . implode(" AND ", $kosullar);
}
$sql .= " ORDER BY olusturulma_tarihi DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($parametreler);
$ilanlar = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İlan Listesi</title>
</head>
<body>
    <h1>İlanlar</h1>
    <p><a href="ekle.php">Yeni İlan Ekle</a></p>

    <form method="GET" style="margin-bottom: 12px;">
        <label>Tür:
            <select name="tur">
                <option value="">Tümü</option>
                <option value="kedi" <?= $turFiltre === 'kedi' ? 'selected' : '' ?>>Kedi</option>
                <option value="kopek" <?= $turFiltre === 'kopek' ? 'selected' : '' ?>>Köpek</option>
                <option value="kus" <?= $turFiltre === 'kus' ? 'selected' : '' ?>>Kuş</option>
                <option value="diger" <?= $turFiltre === 'diger' ? 'selected' : '' ?>>Diğer</option>
            </select>
        </label>
        <label>Durum:
            <select name="durum">
                <option value="">Tümü</option>
                <option value="aktif" <?= $durumFiltre === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="sahiplendirildi" <?= $durumFiltre === 'sahiplendirildi' ? 'selected' : '' ?>>Sahiplendirildi</option>
                <option value="pasif" <?= $durumFiltre === 'pasif' ? 'selected' : '' ?>>Pasif</option>
            </select>
        </label>
        <button type="submit">Filtrele</button>
        <a href="listele.php">Temizle</a>
    </form>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Fotoğraf</th>
                <th>Başlık</th>
                <th>Tür</th>
                <th>Cins</th>
                <th>Yaş</th>
                <th>Cinsiyet</th>
                <th>İlçe</th>
                <th>Durum</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$ilanlar): ?>
                <tr>
                    <td colspan="10">Kriterlere uygun ilan bulunamadı.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($ilanlar as $ilan): ?>
                    <tr>
                        <td><?= htmlspecialchars((string)$ilan['id']) ?></td>
                        <td>
                            <?php if (!empty($ilan['fotograf'])): ?>
                                <img src="<?= htmlspecialchars($ilan['fotograf']) ?>" alt="<?= htmlspecialchars($ilan['baslik']) ?>" width="60">
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($ilan['baslik']) ?></td>
                        <td><?= htmlspecialchars($ilan['tur']) ?></td>
                        <td><?= htmlspecialchars($ilan['cins'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($ilan['yas'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($ilan['cinsiyet']) ?></td>
                        <td><?= htmlspecialchars($ilan['ilce']) ?></td>
                        <td><?= htmlspecialchars($ilan['durum']) ?></td>
                        <td>
                            <a href="duzenle.php?id=<?= (int)$ilan['id'] ?>">Düzenle</a> |
                            <a href="sil.php?id=<?= (int)$ilan['id'] ?>" onclick="return confirm('Bu ilanı silmek istediğine emin misin?')">Sil</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>