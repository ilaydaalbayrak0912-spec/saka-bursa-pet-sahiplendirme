<?php
declare(strict_types=1);
require_once __DIR__.'/../app/katalog.php';
require_once __DIR__.'/../app/basvurular/kaydet.php';
require_once __DIR__.'/../app/ilanlar/panelden-ekle.php';
header('Cache-Control: no-store');
sakaOturum();

$ayar = is_file(__DIR__.'/../config/database.local.php') ? require __DIR__.'/../config/database.local.php' : [];
$sifre = (string)($ayar['panel_sifre'] ?? '');
$mesaj = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && sakaJetonGecerli()) {
    if (isset($_POST['sifre'])) {
        if (strlen($sifre) >= 8 && hash_equals($sifre, (string)$_POST['sifre'])) {
            session_regenerate_id(true);
            $_SESSION['panel'] = true;
        } else {
            sleep(2);
            $mesaj = 'Şifre hatalı.';
        }
    } elseif (isset($_POST['cikis'])) {
        unset($_SESSION['panel']);
    } elseif (isset($_POST['ilan_ekle']) && !empty($_SESSION['panel'])) {
        $mesaj = sakaIlanEkle() ?: 'İlan yayınlandı.';
    } elseif (!empty($_SESSION['panel'])) {
        $db = sakaDb();
        $id = (int)($_POST['id'] ?? 0);
        $db->beginTransaction();
        $s = $db->prepare("SELECT b.ilan_id, i.durum AS ilan_durum FROM basvurular b
            JOIN ilanlar i ON i.id = b.ilan_id WHERE b.id = ? AND b.durum = 'beklemede' FOR UPDATE");
        $s->execute([$id]);
        $b = $s->fetch();
        $karar = $_POST['karar'] ?? '';
        if ($b && $karar === 'reddet') {
            $db->prepare("UPDATE basvurular SET durum = 'reddedildi' WHERE id = ?")->execute([$id]);
        } elseif ($b && $karar === 'onayla' && $b['ilan_durum'] === 'aktif') {
            $db->prepare("UPDATE basvurular SET durum = 'onaylandi' WHERE id = ?")->execute([$id]);
            $db->prepare("UPDATE ilanlar SET durum = 'sahiplendirildi' WHERE id = ?")->execute([$b['ilan_id']]);
            $db->prepare("UPDATE basvurular SET durum = 'kapandi' WHERE ilan_id = ? AND durum = 'beklemede'")->execute([$b['ilan_id']]);
        }
        $db->commit();
        header('Location: panel.php', true, 303);
        exit;
    }
}

$baslik = 'Barınak paneli';
$durumlar = ['beklemede'=>'Bekliyor', 'onaylandi'=>'Onaylandı', 'reddedildi'=>'Reddedildi', 'kapandi'=>'Kapandı'];
require __DIR__.'/../app/views/header.php';
?>
<main class="wrap" style="padding-block:32px 60px">
    <h1>Barınak paneli</h1>
    <?php if (empty($_SESSION['panel'])): ?>
        <p role="alert"><?= metin($mesaj) ?></p>
        <form method="post">
            <input type="hidden" name="jeton" value="<?= metin($_SESSION['jeton']) ?>">
            <label>Panel şifresi <input type="password" name="sifre" required></label>
            <button class="action">Giriş yap</button>
        </form>
    <?php else: ?>
        <form method="post">
            <input type="hidden" name="jeton" value="<?= metin($_SESSION['jeton']) ?>">
            <button name="cikis" value="1">Çıkış yap</button>
        </form>
        <p role="status"><?= metin($mesaj) ?></p>
        <details>
            <summary>Yeni ilan ekle</summary>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="jeton" value="<?= metin($_SESSION['jeton']) ?>">
                <p><label>Ad <input name="baslik" maxlength="150" required></label></p>
                <p><label>Tür <select name="tur"><option value="kedi">Kedi</option><option value="kopek">Köpek</option><option value="kus">Kuş</option><option value="diger">Diğer</option></select></label></p>
                <p><label>Cinsiyet <select name="cinsiyet"><option value="disi">Dişi</option><option value="erkek">Erkek</option><option value="bilinmiyor">Belirtilmedi</option></select></label></p>
                <p><label>Cins <input name="cins" maxlength="100"></label></p>
                <p><label>Yaş <input name="yas" maxlength="50" placeholder="2 yaş"></label></p>
                <p><label>İlçe <input name="ilce" maxlength="80" required></label></p>
                <p><label>Açıklama <textarea name="aciklama" maxlength="2000" rows="4" required></textarea></label></p>
                <p><label>Fotoğraf (en fazla 2 MB) <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required></label></p>
                <button class="action" name="ilan_ekle" value="1">İlanı yayınla</button>
            </form>
        </details>
        <h2>Başvurular</h2>
        <?php $liste = sakaDb()->query('SELECT b.*, i.baslik AS hayvan FROM basvurular b
            JOIN ilanlar i ON i.id = b.ilan_id ORDER BY b.id DESC')->fetchAll(); ?>
        <?php if (!$liste): ?><p>Henüz başvuru yok.</p><?php endif ?>
        <?php foreach ($liste as $b): ?>
            <article style="background:#fff;border:1px solid #e2e5db;border-radius:16px;padding:20px;margin-top:16px;overflow-wrap:anywhere">
                <h2>#<?= (int)$b['id'] ?> · <?= metin($b['hayvan']) ?> · <?= metin($durumlar[$b['durum']]) ?></h2>
                <p><b><?= metin($b['ad_soyad']) ?></b> · <?= metin($b['telefon']) ?> · <?= metin($b['eposta']) ?></p>
                <p><?= metin($b['ilce']) ?> · <?= metin($b['ev_tipi']) ?> · <?= metin($b['evde_cocuk_hayvan']) ?></p>
                <p><b>Deneyim:</b> <?= metin($b['deneyim']) ?></p>
                <p><b>Gerekçe:</b> <?= metin($b['gerekce']) ?></p>
                <?php if ($b['durum'] === 'beklemede'): ?>
                    <form method="post">
                        <input type="hidden" name="jeton" value="<?= metin($_SESSION['jeton']) ?>">
                        <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                        <button class="action" name="karar" value="onayla">Onayla</button>
                        <button name="karar" value="reddet">Reddet</button>
                    </form>
                <?php endif ?>
            </article>
        <?php endforeach ?>
    <?php endif ?>
</main>
<?php require __DIR__.'/../app/views/footer.php'; ?>
