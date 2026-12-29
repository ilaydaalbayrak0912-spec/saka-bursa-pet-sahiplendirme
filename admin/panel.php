<?php
require_once __DIR__.'/../app/oturum.php';
require_once __DIR__.'/../app/katalog.php';
require_once __DIR__.'/ilan.php';
yoneticiGerekli();
$pdo = sakaDb();
function e($str): string { return metin((string)$str); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    istekKontrol();
    $islem = sakaPost('islem');
    try {
        if ($islem === 'reddet') {
            $id = (int)sakaPost('basvuru_id');
            $stmt = $pdo->prepare("UPDATE basvurular SET durum = 'reddedildi' WHERE id = ? AND durum = 'beklemede'");
            $stmt->execute([$id]);
            $_SESSION['flash'] = $stmt->rowCount()
                ? ['info', 'Başvuru reddedildi.']
                : ['err', 'Bu başvuru zaten işlenmiş.'];

        } elseif ($islem === 'onayla') {
            $id = (int)sakaPost('basvuru_id');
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

        } else {
            $_SESSION['flash'] = ['ok', ilanIslemi($pdo, $islem)];
        }
    } catch (DomainException $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $_SESSION['flash'] = ['err', $e->getMessage()];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $_SESSION['flash'] = ['err', 'İşlem sırasında veritabanı hatası oluştu.'];
    }

    header('Location: panel.php', true, 303);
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
if (!is_string($filtre) || !array_key_exists($filtre, $durumEtiketleri)) {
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
    body { font-family: system-ui, -apple-system, sans-serif; background: #fffcf6; margin: 0; color: #222; }
    header { background: #153f37; color: #fff; padding: 14px 20px; }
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
    .filters a.active { background: #185b49; color: #fff; }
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
    .btn-primary { background: #185b49; }
    .btn-success { background: #16a34a; }
    .btn-danger { background: #dc2626; }
    .row-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; }
    label { display: block; font-size: 13px; font-weight: 600; margin-top: 10px; }
    input, select, textarea { width: 100%; padding: 9px; margin-top: 4px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
    .alert { padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
    .alert-ok { background: #dcfce7; color: #166534; }
    .alert-info { background: #e0f2fe; color: #075985; }
    .alert-err { background: #fee2e2; color: #991b1b; }
  .row-2 {max-width:100%} .btn {min-height:36px} td {overflow-wrap:anywhere;min-width:100px}
    @media(max-width:700px){.stats {grid-template-columns:1fr 1fr} nav {flex-wrap:wrap} .card {padding:14px}}
    @media(max-width:760px) {
      .table-wrap {background:transparent;box-shadow:none}
      table,tbody,tr,td {display:block}
      thead {position:absolute;clip-path:inset(50%);width:1px;height:1px;overflow:hidden}
      tr {background:white;border-radius:10px;margin-bottom:16px;border:1px solid #dce5e1}
      td {padding:8px 12px}
      td[data-alan]::before {content:attr(data-alan);display:block;color:#475569;font-size:12px;font-weight:600}
      td:last-child {display:flex;align-items:center;gap:12px;flex-wrap:wrap;border:0}
      td:last-child form {margin:0!important}
      td .btn {min-height:42px}
      .row-2 label {min-width:0}
      .stats {grid-template-columns:repeat(2,minmax(0,1fr))}
      .stat {padding:12px;overflow-wrap:anywhere}
    }
  </style>
</head>
<body>
  <header>
    <div class="container topbar">
      <a class="brand" href="panel.php">🐾 Saka Bursa Yönetici Paneli</a>
      <nav>
        <a href="#ilanlar">İlan Listesi</a>
        <a href="panel.php#ekle">İlan Ekle</a>
        <a href="../index.php" target="_blank" rel="noopener">Siteyi Gör</a>
        <form method="post" action="cikis.php"><input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf']) ?>"><button class="btn btn-danger">Çıkış · <?= e($_SESSION['admin_ad']) ?></button></form>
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
                <td data-alan="İlan"><strong><?= e($b['ilan_baslik']) ?></strong></td>
                <td data-alan="Başvuran">
                  <strong><?= e($b['ad_soyad']) ?></strong><br>
                  <?= e($b['telefon']) ?><br>
                  <?= e($b['eposta']) ?><br>
                  İlçe: <?= e($b['ilce']) ?>
                </td>
                <td data-alan="Ev ve deneyim">
                  Ev: <?= e($b['ev_tipi']) ?><br>
                  Çocuk/Hayvan: <?= e($b['evde_cocuk_hayvan']) ?><br>
                  Deneyim: <?= e($b['deneyim']) ?>
                </td>
                <td data-alan="Gerekçe"><?= nl2br(e($b['gerekce'])) ?></td>
                <td data-alan="Durum"><span class="badge <?= e($b['durum']) ?>"><?= e($durumEtiketleri[$b['durum']] ?? $b['durum']) ?></span></td>
                <td>
                  <?php if ($b['durum'] === 'beklemede' && $b['ilan_durum'] === 'aktif'): ?>
                    <form method="POST" style="margin-bottom: 6px;" onsubmit="return confirm('Bu başvuruyu onaylayınca ilan sahiplendirildi olur ve diğer bekleyen başvurular kapanır. Emin misiniz?');">
                      <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf']) ?>">
                      <input type="hidden" name="islem" value="onayla">
                      <input type="hidden" name="basvuru_id" value="<?= (int)$b['id'] ?>">
                      <button class="btn btn-success" type="submit">Onayla</button>
                    </form>
                    <form method="POST" onsubmit="return confirm('Başvuruyu reddetmek istediğinize emin misiniz?');">
                      <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf']) ?>">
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

    <?php require __DIR__.'/ilan-form.php'; ?>
    <h2 id="ilanlar" style="margin-top: 28px;">Mevcut İlanlar (<?= count($ilanlar) ?>)</h2>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Başlık</th><th>Bilgi</th><th>İlçe</th><th>Durum</th><th>İşlem</th></tr>
        </thead>
        <tbody>
          <?php foreach ($ilanlar as $i): ?>
            <tr>
              <td data-alan="Başlık"><strong><?= e($i['baslik']) ?></strong></td>
              <td data-alan="Bilgi"><?= e(turAdi($i['tur']) . ($i['cins'] ? ' · ' . $i['cins'] : '') . ($i['yas'] ? ' · ' . $i['yas'] : '') . ' · ' . cinsiyetAdi($i['cinsiyet'])) ?></td>
              <td data-alan="İlçe"><?= e($i['ilce']) ?></td>
              <td data-alan="Durum"><span class="badge <?= e($i['durum']) ?>"><?= e(['aktif'=>'Aktif','sahiplendirildi'=>'Sahiplendirildi','pasif'=>'Pasif'][$i['durum']]) ?></span></td>
              <td>
                <?php if ($i['durum'] !== 'sahiplendirildi'): ?>
                <a href="?duzenle=<?= (int)$i['id'] ?>#ekle">Düzenle</a>
                <form method="POST" onsubmit="return confirm('Bu ilanı silmek istediğinize emin misiniz?');">
                  <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf']) ?>">
                  <input type="hidden" name="islem" value="ilan_sil">
                  <input type="hidden" name="ilan_id" value="<?= (int)$i['id'] ?>">
                  <button class="btn btn-danger" type="submit">Sil</button>
                </form>
                <?php else: ?>Tamamlandı<?php endif ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>
