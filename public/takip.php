<?php
require __DIR__.'/../app/oturum.php';
require __DIR__.'/../app/katalog.php';
$baslik = 'Başvuru takibi';
$yeni = $_SESSION['yeni_kod'] ?? '';

$kod = $yeni;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    istekKontrol();
    $kod = strtolower(sakaPost('kod'));
}
$kayit = null;
if ($kod !== '') {
    try {
        $q = sakaDb()->prepare('SELECT b.durum,i.baslik FROM basvuru_takip t
        JOIN basvurular b ON t.basvuru_id=b.id JOIN ilanlar i ON i.id=b.ilan_id WHERE t.kod_ozeti=?');
        $q->execute([hash('sha256',$kod)]);
        $kayit = $q->fetch();
    } catch (Throwable $e) {
        sakaHata(503, 'Takip bilgilerine şu anda ulaşılamıyor. Lütfen tekrar deneyin.');
    }
}
unset($_SESSION['yeni_kod']);
$mesaj = [
    'beklemede'=>'Başvurunuz bize ulaştı. Barınak ekibi inceliyor.',
    'onaylandi'=>'Onaylandı! Teslim için sizinle iletişime geçeceğiz.',
    'reddedildi'=>'Başvurunuz bu kez onaylanmadı. Diğer dostlarımıza göz atabilirsiniz.',
    'kapandi'=>'Başvurunuz kapandı. Bu dostumuz yuvasını buldu. İlginiz için teşekkürler!'
];
require __DIR__.'/../app/views/header.php';
?>
<main class="wrap aydinlatma">
<h1>Başvuru takibi</h1>
<?php if ($yeni): ?>
<p>Takip kodunuzu şimdi kaydedin. Bu kod yalnızca bir kez gösterilir. Başkalarıyla paylaşmayın.</p>
<code style="overflow-wrap:anywhere"><?= metin($yeni) ?></code>
<?php endif ?>
<?php if ($kayit): ?>
<h2><?= metin($kayit['baslik']) ?></h2>
<p role="status"><?= metin($mesaj[$kayit['durum']]) ?></p>
<?php elseif ($kod): ?><p role="alert">Bu kodla başvuru bulunamadı.</p><?php endif ?>
<form method="post" class="takip">
<input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf'] ?>">
<label>Takip kodu <input name="kod" required minlength="32" maxlength="32" autocomplete="off"></label>
<button class="action">Durumu sorgula</button>
</form>
<a href="./#ilanlar">İlanlara dön</a>
</main>
<?php require __DIR__.'/../app/views/footer.php'; ?>
