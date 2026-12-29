<?php
// $ilan değişkeni ilan-sayfasi.php üzerinden veritabanından gelir.
$esc = static fn($v): string => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$ilanId = (int)($ilan['id'] ?? 0);
?>

<main class="saka-form">
    <a class="saka-form-geri" href="detay.php?id=<?= $ilanId ?>">← İlana dön</a>
    <h1 class="saka-form-baslik"><?= $esc($ilan['baslik']) ?> için Sahiplenme Başvurusu</h1>
    <p class="saka-form-aciklama">
        <?= $esc($ilan['ilce']) ?> · <?= $esc($ilan['yas'] ?? '') ?> <?= $esc($ilan['cins'] ?? '') ?>
    </p>

    <form action="" method="POST" class="saka-form-kart">
        <?php foreach ($hatalar as $hata): ?>
            <p class="saka-form-not" role="alert"><?= $esc($hata) ?></p>
        <?php endforeach ?>
        <?php if (isset($_GET['gonderildi'])): ?>
            <p class="saka-form-not" role="status">Başvurunuz bize ulaştı, barınak ekibi inceliyor.
                <?php if (!empty($_SESSION['basvuru_no'])): ?>Başvuru numaranız: <b><?= (int)$_SESSION['basvuru_no'] ?></b>. <a href="durum.php">Durumu sorgula</a><?php endif ?></p>
        <?php endif ?>
        <input type="hidden" name="jeton" value="<?= $esc($_SESSION['jeton']) ?>">
        <input type="hidden" name="ilan_id" value="<?= $ilanId ?>">

        <div class="saka-form-grup">
            <label class="saka-form-etiket" for="ad_soyad">Ad Soyad *</label>
            <input class="saka-form-input" type="text" id="ad_soyad" name="ad_soyad" value="<?= $esc($_POST['ad_soyad'] ?? '') ?>" maxlength="100" required>
        </div>

        <div class="saka-form-grup">
            <label class="saka-form-etiket" for="eposta">E-posta *</label>
            <input class="saka-form-input" type="email" id="eposta" name="eposta" value="<?= $esc($_POST['eposta'] ?? '') ?>" maxlength="150" required>
        </div>

        <div class="saka-form-grup">
            <label class="saka-form-etiket" for="telefon">Telefon *</label>
            <input class="saka-form-input" type="tel" id="telefon" name="telefon" value="<?= $esc($_POST['telefon'] ?? '') ?>" maxlength="20" placeholder="05XX XXX XX XX" required>
        </div>

        <div class="saka-form-grup">
            <label class="saka-form-etiket" for="ilce">Bursa İlçesi *</label>
            <input class="saka-form-input" type="text" id="ilce" name="ilce" value="<?= $esc($_POST['ilce'] ?? '') ?>" maxlength="80" required>
        </div>

        <div class="saka-form-grup">
            <label class="saka-form-etiket" for="ev_tipi">Ev Tipi *</label>
            <select class="saka-form-select" id="ev_tipi" name="ev_tipi" required>
                <option value="">Seçiniz...</option>
                <option value="Apartman dairesi" <?= ($_POST['ev_tipi'] ?? '') === 'Apartman dairesi' ? 'selected' : '' ?>>Apartman dairesi</option>
                <option value="Müstakil / bahçeli ev" <?= ($_POST['ev_tipi'] ?? '') === 'Müstakil / bahçeli ev' ? 'selected' : '' ?>>Müstakil / bahçeli ev</option>
                <option value="Site içi daire" <?= ($_POST['ev_tipi'] ?? '') === 'Site içi daire' ? 'selected' : '' ?>>Site içi daire</option>
                <option value="Diğer" <?= ($_POST['ev_tipi'] ?? '') === 'Diğer' ? 'selected' : '' ?>>Diğer</option>
            </select>
        </div>

        <div class="saka-form-grup">
            <label class="saka-form-etiket" for="evde_cocuk_hayvan">Evde çocuk veya başka hayvan var mı? *</label>
            <input class="saka-form-input" type="text" id="evde_cocuk_hayvan" name="evde_cocuk_hayvan" value="<?= $esc($_POST['evde_cocuk_hayvan'] ?? '') ?>" maxlength="150" placeholder="Örn: Çocuk yok, 1 kedi var" required>
        </div>

        <div class="saka-form-grup">
            <label class="saka-form-etiket" for="deneyim">Daha önce evcil hayvan deneyiminiz oldu mu? *</label>
            <textarea class="saka-form-textarea" id="deneyim" name="deneyim" rows="3" required><?= $esc($_POST['deneyim'] ?? '') ?></textarea>
        </div>

        <div class="saka-form-grup">
            <label class="saka-form-etiket" for="gerekce">Neden <?= $esc($ilan['baslik']) ?>'ı sahiplenmek istiyorsunuz? *</label>
            <textarea class="saka-form-textarea" id="gerekce" name="gerekce" rows="4" required><?= $esc($_POST['gerekce'] ?? '') ?></textarea>
        </div>

        <div class="saka-form-onay">
            <label>
                <input type="checkbox" name="kvkk_onay" required>
                <span><a href="aydinlatma.php">Aydınlatma metnini</a> okudum.</span>
            </label>
        </div>

        <div class="form-butonlar">
            <button type="submit" class="saka-form-buton">Başvuruyu Gönder</button>
        </div>
    </form>
</main>
