<?php
declare(strict_types=1);
// Eski taslaklar doğrudan web isteği kabul etmez. İşlemler admin/panel.php içinde.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $pdo = sakaDb();
    $stmt = $pdo->prepare("DELETE FROM ilanlar WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: listele.php");
exit;
