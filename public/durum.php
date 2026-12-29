<?php
declare(strict_types=1);
require_once __DIR__.'/../app/katalog.php';
require_once __DIR__.'/../app/basvurular/kaydet.php';
header('Cache-Control: no-store');
sakaOturum();
$sonuc = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && sakaJetonGecerli()) {
    $s = sakaDb()->prepare('SELECT b.durum, i.baslik FROM basvurular b JOIN ilanlar i ON i.id = b.ilan_id WHERE b.id = ? AND b.eposta = ?');
    $s->execute([(int)($_POST['no'] ?? 0), trim((string)($_POST['eposta'] ?? ''))]);
    $b = $s->fetch();
    if (!$b) {
        sleep(1);
        $sonuc = 'Bu bilgilerle bir başvuru bulunamadı.';
    } else {
        $sonuc = match ($b['durum']) {
            'beklemede' => 'Başvurunuz bize ulaştı, barınak ekibi inceliyor.',
            'onaylandi' => 'Tebrikler! Teslim için sizinle iletişime geçeceğiz.',
            'reddedildi' => 'Başvurunuz bu kez onaylanmadı. Diğer dostlarımıza göz atabilirsiniz.',
            'kapandi' => $b['baslik'].' yuvasını buldu 🐾 İlginiz için teşekkür ederiz. Yuva bekleyen başka canlar da var, tanışmak ister misiniz?',
        };
    }
}
$baslik = 'Başvuru durumu';
require __DIR__.'/../app/views/header.php';
?>
<main class="wrap" style="padding-block:32px 60px">
    <h1>Başvuru durumu</h1>
    <form method="post">
        <input type="hidden" name="jeton" value="<?= metin($_SESSION['jeton']) ?>">
        <p><label>Başvuru numarası <input type="number" name="no" min="1" required></label></p>
        <p><label>E-posta <input type="email" name="eposta" required></label></p>
        <button class="action">Sorgula</button>
    </form>
    <p role="status"><?= metin($sonuc) ?></p>
</main>
<?php require __DIR__.'/../app/views/footer.php'; ?>
