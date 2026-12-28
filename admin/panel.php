<?php
session_start();

$db = require __DIR__ . '/../config/database.local.php';
$dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset=utf8mb4";
$pdo = new PDO($dsn, $db['user'], $db['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

function e($str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

if (empty($_SESSION['admin_id'])) {
    header('Location: giris.php');
    exit;
}

if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['admin_csrf'], $_POST['csrf_token'])) {
        $_SESSION['flash'] = ['err', 'Güvenlik doğrulaması başarısız.'];
        header('Location: panel.php');
        exit;
    }

    $islem = $_POST['islem'] ?? '';

    try {
        if ($islem === 'reddet') {
            $id = (int)($_POST['basvuru_id'] ?? 0);
            $stmt = $pdo->prepare("UPDATE basvurular SET durum = 'reddedildi' WHERE id = ? AND durum = 'beklemede'");
            $stmt->execute([$id]);
            $_SESSION['flash'] = $stmt->rowCount()
                ? ['info', 'Başvuru reddedildi.']
                : ['err', 'Bu başvuru zaten işlenmiş.'];

        } elseif ($islem === 'onayla') {
            $id = (int)($_POST['basvuru_id'] ?? 0);
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("
                SELECT b.id, b.ilan_id, b.ad_soyad, b.durum AS b_durum, i.baslik AS ilan_baslik, i.durum AS i_durum
                FROM basvurular b
                JOIN ilanlar i ON i.id = b.ilan_id
                WHERE b.id = ?
                FOR UPDATE
            ");
            $stmt->execute([$id]);
            $kayit = $stmt->fetch();

            if (!$kayit || $kayit['b_durum'] !== 'beklemede' || $kayit['i_durum'] !== 'aktif') {
                $pdo->rollBack();
                $_SESSION['flash'] = ['err', 'Bu başvuru işlenemedi (ilan zaten sahiplendirilmiş olabilir).'];
            } else {
                $pdo->prepare("UPDATE basvurular SET durum = 'onaylandi' WHERE id = ?")->execute([$id]);
                $pdo->prepare("UPDATE ilanlar SET durum = 'sahiplendirildi' WHERE id = ?")->execute([$kayit['ilan_id']]);

                $kapat = $pdo->prepare("
                    UPDATE basvurular
                    SET durum = 'kapandi'
                    WHERE ilan_id = ? AND id != ? AND durum = 'beklemede'
                ");
                $kapat->execute([$kayit['ilan_id'], $id]);

                $pdo->commit();
                $_SESSION['flash'] = [
                    'ok',
                    $kayit['ilan_baslik'] . ' için ' . $kayit['ad_soyad'] . ' başvurusu onaylandı. İlan sahiplendirildi olarak güncellendi.'
                ];
            }

        } elseif ($islem === 'ilan_ekle') {
            $baslik   = trim($_POST['baslik'] ?? '');
            $tur      = $_POST['tur'] ?? '';
            $cins     = trim($_POST['cins'] ?? '');
            $yas      = trim($_POST['yas'] ?? '');
            $cinsiyet = $_POST['cinsiyet'] ?? 'bilinmiyor';
            $ilce     = trim($_POST['ilce'] ?? '');
            $aciklama = trim($_POST['aciklama'] ?? '');

            if (
                $baslik === '' ||
                !in_array($tur, ['kedi', 'kopek', 'kus', 'diger'], true) ||
                !in_array($cinsiyet, ['disi', 'erkek', 'bilinmiyor'], true) ||
                $ilce === '' ||
                $aciklama === ''
            ) {
                $_SESSION['flash'] = ['err', 'Lütfen zorunlu ilan alanlarını doldurun.'];
            } else {
                $pdo->prepare("
                    INSERT INTO ilanlar (baslik, tur, cins, yas, cinsiyet, ilce, aciklama, durum)
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'aktif')
                ")->execute([
                    $baslik,
                    $tur,
                    $cins !== '' ? $cins : null,
                    $yas !== '' ? $yas : null,
                    $cinsiyet,
                    $ilce,
                    $aciklama
                ]);
                $_SESSION['flash'] = ['ok', $baslik . ' ilanı yayınlandı.'];
            }

        } elseif ($islem === 'ilan_sil') {
            $id = (int)($_POST['ilan_id'] ?? 0);
            $pdo->prepare("DELETE FROM ilanlar WHERE id = ?")->execute([$id]);
            $_SESSION['flash'] = ['info', 'İlan silindi.'];
        }
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $_SESSION['flash'] = ['err', 'İşlem sırasında veritabanı hatası oluştu.'];
    }

    header('Location: panel.php');
    exit;
}

$durumEtiketleri = [
    'tumu'       => 'Tümü',
    'beklemede'  => 'Beklemede',
    'onaylandi'  => 'Onaylandı',
    'reddedildi' => 'Reddedildi',
    'kapandi'    => 'Kapandı',
];

$filtre = $_GET['durum'] ?? 'tumu';
if (!array_key_exists($filtre, $durumEtiketleri)) {
    $filtre = 'tumu';
}

$sayaclar = $pdo->query("
    SELECT
      (SELECT COUNT(*) FROM basvurular WHERE durum = 'beklemede') AS bekleyen,
      (SELECT COUNT(*) FROM basvurular WHERE durum = 'onaylandi') AS onaylanan,
      (SELECT COUNT(*) FROM ilanlar WHERE durum = 'aktif') AS aktif_ilan,
      (SELECT COUNT(*) FROM ilanlar WHERE durum = 'sahiplendirildi') AS sahiplendirildi
")->fetch();

if ($filtre === 'tumu') {
    $basvurular = $pdo->query("
        SELECT b.*, i.baslik AS ilan_baslik, i.durum AS ilan_durum
        FROM basvurular b
        JOIN ilanlar i ON i.id = b.ilan_id
        ORDER BY FIELD(b.durum, 'beklemede', 'onaylandi', 'reddedildi', 'kapandi'), b.olusturulma_tarihi DESC
    ")->fetchAll();
} else {
    $stmt = $pdo->prepare("
        SELECT b.*, i.baslik AS ilan_baslik, i.durum AS ilan_durum
        FROM basvurular b
        JOIN ilanlar i ON i.id = b.ilan_id
        WHERE b.durum = ?
        ORDER BY b.olusturulma_tarihi DESC
    ");
    $stmt->execute([$filtre]);
    $basvurular = $stmt->fetchAll();
}

$ilanlar = $pdo->query("SELECT * FROM ilanlar ORDER BY durum ASC, id DESC")->fetchAll();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Yönetici Paneli - Saka Bursa</title>
  <style>
    body { font-family: system-ui, -apple-system, sans-serif; background: #f4f6f8; margin: 0; color: #222; }
    header { background: #1e293b; color: #fff; padding: 14px 20px; }
    .container { max-width: 1120px; margin: 0 auto; padding: 0 16px; }
    .topbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
    .brand { color: #fff; text-decoration: none; font-weight: 700; font-size: 18px; }
    nav { display: flex; gap: 14px; flex-wrap: wrap; }
    nav a { color: #e2e8f0; text-decoration: none; font-size: 14px; }
    nav a:hover { color: #fff; text-decoration: underline; }
    main { padding: 24px 0 48px; }
    .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 24px; }
    .stat { background: #fff; padding: 18px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.05); }
    .stat span { display: block; color: #64748b; font-size: 13px; }
    .stat strong { display: block; font-size: 28px; margin-top: 6px; color: #0f172a; }
    .card { background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.05); margin-top: 24px; }
    .filters { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 12px; }
    .filters a { padding: 6px 12px; background: #e2e8f0; color: #1e293b; text-decoration: none; border-radius: 6px; font-size: 13px; }
    .filters a.active { background: #2563eb; color: #fff; }
    .table-wrap { overflow-x: auto; background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.05); }
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    th, td { padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: left; vertical-align: top; }
    th { background: #f8fafc; font-weight: 600; color: #475569; }
    .badge { display: inline-block; padding: 3px 8px; border-radius: 999px; font-size: 12px; font-weight: 600; }
    .badge.beklemede, .badge.aktif { background: #dbeafe; color: #1e40af; }
    .badge.onaylandi, .badge.sahiplendirildi { background: #dcfce7; color: #166534; }
    .badge.reddedildi { background: #fee2e2; color: #991b1b; }
    .badge.kapandi, .badge.pasif { background: #e2e8f0; color: #475569; }
    .btn { padding: 7px 12px; border: 0; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; color: #fff; }
    .btn-primary { background: #2563eb; }
    .btn-success { background: #16a34a; }
    .btn-danger { background: #dc2626; }
    .row-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; }
    label { display: block; font-size: 13px; font-weight: 600; margin-top: 10px; }
    input, select, textarea { width: 100%; padding: 9px; margin-top: 4px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
    .alert { padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
    .alert-ok { background: #dcfce7; color: #166534; }
    .alert-info { background: #e0f2fe; color: #075985; }
    .alert-err { background: #fee2e2; color: #991b1b; }
  </style>
</head>
<body>
  <header>
    <div class="container topbar">
      <a class="brand" href="panel.php">🐾 Saka Bursa Yönetici Paneli</a>
      <nav>
        <a href="../app/ilanlar/listele.php">İlan Listesi</a>
        <a href="../app/ilanlar/ekle.php">İlan Ekle</a>
        <a href="../index.php" target="_blank" rel="noopener">Siteyi Gör</a>
        <a href="cikis.php">Çıkış (<?= e($_SESSION['admin_ad']) ?>)</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <?php if ($flash): ?>
      <div class="alert alert-<?= e($flash[0]) ?>"><?= e($flash[1]) ?></div>
    <?php endif; ?>

    <section class="stats">
      <div class="stat"><span>Bekleyen Başvuru</span><strong><?= (int)$sayaclar['bekleyen'] ?></strong></div>
      <div class="stat"><span>Onaylanan Başvuru</span><strong><?= (int)$sayaclar['onaylanan'] ?></strong></div>
      <div class="stat"><span>Aktif İlan</span><strong><?= (int)$sayaclar['aktif_ilan'] ?></strong></div>
      <div class="stat"><span>Sahiplendirilen</span><strong><?= (int)$sayaclar['sahiplendirildi'] ?></strong></div>
    </section>

    <h2>Başvurular</h2>
    <div class="filters">
      <?php foreach ($durumEtiketleri as $key => $etiket): ?>
        <a class="<?= $filtre === $key ? 'active' : '' ?>" href="?durum=<?= urlencode($key) ?>"><?= e($etiket) ?></a>
      <?php endforeach; ?>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>İlan</th>
            <th>Başvuran</th>
            <th>Ev & Deneyim</th>
            <th>Gerekçe</th>
            <th>Durum</th>
            <th>İşlem</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($basvurular)): ?>
            <tr><td colspan="6">Bu filtrede başvuru yok.</td></tr>
          <?php else: ?>
            <?php foreach ($basvurular as $b): ?>
              <tr>
                <td><strong><?= e($b['ilan_baslik']) ?></strong></td>
                <td>
                  <strong><?= e($b['ad_soyad']) ?></strong><br>
                  <?= e($b['telefon']) ?><br>
                  <?= e($b['eposta']) ?><br>
                  İlçe: <?= e($b['ilce']) ?>
                </td>
                <td>
                  Ev: <?= e($b['ev_tipi']) ?><br>
                  Çocuk/Hayvan: <?= e($b['evde_cocuk_hayvan']) ?><br>
                  Deneyim: <?= e($b['deneyim']) ?>
                </td>
                <td><?= nl2br(e($b['gerekce'])) ?></td>
                <td><span class="badge <?= e($b['durum']) ?>"><?= e($durumEtiketleri[$b['durum']] ?? $b['durum']) ?></span></td>
                <td>
                  <?php if ($b['durum'] === 'beklemede' && $b['ilan_durum'] === 'aktif'): ?>
                    <form method="POST" style="margin-bottom: 6px;" onsubmit="return confirm('Bu başvuruyu onaylayınca ilan sahiplendirildi olur ve diğer bekleyen başvurular kapanır. Emin misiniz?');">
                      <input type="hidden" name="csrf_token" value="<?= e($_SESSION['admin_csrf']) ?>">
                      <input type="hidden" name="islem" value="onayla">
                      <input type="hidden" name="basvuru_id" value="<?= (int)$b['id'] ?>">
                      <button class="btn btn-success" type="submit">Onayla</button>
                    </form>
                    <form method="POST" onsubmit="return confirm('Başvuruyu reddetmek istediğinize emin misiniz?');">
                      <input type="hidden" name="csrf_token" value="<?= e($_SESSION['admin_csrf']) ?>">
                      <input type="hidden" name="islem" value="reddet">
                      <input type="hidden" name="basvuru_id" value="<?= (int)$b['id'] ?>">
                      <button class="btn btn-danger" type="submit">Reddet</button>
                    </form>
                  <?php else: ?>
                    <span>Tamamlandı</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="card">
      <h2 style="margin-top: 0;">Yeni İlan Ekle</h2>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['admin_csrf']) ?>">
        <input type="hidden" name="islem" value="ilan_ekle">
        <div class="row-2">
          <div>
            <label>Hayvanın Adı / Başlık</label>
            <input type="text" name="baslik" required maxlength="150" placeholder="Örn: Boncuk">
          </div>
          <div>
            <label>Tür</label>
            <select name="tur" required>
              <option value="kedi">Kedi</option>
              <option value="kopek">Köpek</option>
              <option value="kus">Kuş</option>
              <option value="diger">Diğer</option>
            </select>
          </div>
          <div>
            <label>Cinsiyet</label>
            <select name="cinsiyet" required>
              <option value="disi">Dişi</option>
              <option value="erkek">Erkek</option>
              <option value="bilinmiyor">Bilinmiyor</option>
            </select>
          </div>
          <div>
            <label>Cins / Irk</label>
            <input type="text" name="cins" placeholder="Örn: Melez (tekir)">
          </div>
          <div>
            <label>Yaş</label>
            <input type="text" name="yas" placeholder="Örn: 1 yaş">
          </div>
          <div>
            <label>İlçe</label>
            <input type="text" name="ilce" required placeholder="Örn: Nilüfer">
          </div>
        </div>
        <label>Açıklama</label>
        <textarea name="aciklama" rows="3" required placeholder="Sağlık durumu, karakteri vb."></textarea>
        <p><button class="btn btn-primary" type="submit">İlanı Yayınla</button></p>
      </form>
    </div>

    <h2 style="margin-top: 28px;">Mevcut İlanlar (<?= count($ilanlar) ?>)</h2>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Başlık</th><th>Bilgi</th><th>İlçe</th><th>Durum</th><th>İşlem</th></tr>
        </thead>
        <tbody>
          <?php foreach ($ilanlar as $i): ?>
            <tr>
              <td><strong><?= e($i['baslik']) ?></strong></td>
              <td><?= e(ucfirst($i['tur']) . ($i['cins'] ? ' · ' . $i['cins'] : '') . ($i['yas'] ? ' · ' . $i['yas'] : '') . ' · ' . $i['cinsiyet']) ?></td>
              <td><?= e($i['ilce']) ?></td>
              <td><span class="badge <?= e($i['durum']) ?>"><?= e($i['durum']) ?></span></td>
              <td>
                <form method="POST" onsubmit="return confirm('Bu ilanı ve bağlı başvuruları silmek istediğinize emin misiniz?');">
                  <input type="hidden" name="csrf_token" value="<?= e($_SESSION['admin_csrf']) ?>">
                  <input type="hidden" name="islem" value="ilan_sil">
                  <input type="hidden" name="ilan_id" value="<?= (int)$i['id'] ?>">
                  <button class="btn btn-danger" type="submit">Sil</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>