<?php
declare(strict_types=1);
require_once __DIR__ . '/../database.php';

$pdo = sakaDb();
$stmt = $pdo->query("SELECT * FROM ilanlar ORDER BY olusturulma_tarihi DESC");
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
    <a href="ekle.php">Yeni İlan Ekle</a>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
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
            <?php foreach ($ilanlar as $ilan): ?>
                <tr>
                    <td><?= htmlspecialchars((string)$ilan['id']) ?></td>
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
        </tbody>
    </table>
</body>
</html>