<?php
declare(strict_types=1);
require_once __DIR__ . '/../database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $pdo = sakaDb();
    $stmt = $pdo->prepare("DELETE FROM ilanlar WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: listele.php");
exit;
