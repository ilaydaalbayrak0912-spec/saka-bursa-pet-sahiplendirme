<?php
// $ilan değişkeni ilan-sayfasi.php üzerinden veritabanından gelir.
$esc = static fn($v): string => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$ilanId = (int)($ilan['id'] ?? 0);
?>



<section class="form-kapsayici">
    <h1><?= $esc($ilan['baslik']) ?> için Sahiplenme Başvurusu</h1>
    <p class="form-alt-baslik">
        <?= $esc($ilan['ilce']) ?> · <?= $esc($ilan['yas'] ?? '') ?> <?= $esc($ilan['cins'] ?? '') ?>
    </p>

    <?php if ($hata): ?><p role="alert"><?= $esc($hata) ?></p><?php endif ?>
    <form action="basvuru.php?ilan_id=<?= $ilanId ?>" method="POST" class="basvuru-formu">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf'] ?>">
        <input type="hidden" name="form_kodu" value="<?= $_SESSION['form'][$id] ?>">
        <input type="hidden" name="ilan_id" value="<?= $ilanId ?>">

        <div class="form-grup">
            <label for="ad_soyad">Ad Soyad *</label>
            <input type="text" id="ad_soyad" value="<?= $esc(sakaPost('ad_soyad')) ?>" name="ad_soyad" maxlength="100" required>
        </div>

        <div class="form-grup">
            <label for="eposta">E-posta *</label>
            <input type="email" id="eposta" value="<?= $esc(sakaPost('eposta')) ?>" name="eposta" maxlength="150" required>
        </div>

        <div class="form-grup">
            <label for="telefon">Telefon *</label>
            <input type="tel" id="telefon" value="<?= $esc(sakaPost('telefon')) ?>" name="telefon" maxlength="20" placeholder="05XX XXX XX XX" required>
        </div>

        <div class="form-grup">
            <label for="ilce">Bursa İlçesi *</label>
            <input type="text" id="ilce" value="<?= $esc(sakaPost('ilce')) ?>" name="ilce" maxlength="80" required>
        </div>

        <div class="form-grup">
            <label for="ev_tipi">Ev Tipi *</label>
            <select id="ev_tipi" name="ev_tipi" required>
                <option value="">Seçiniz...</option>
                <option value="Apartman dairesi" <?= sakaPost('ev_tipi') === 'Apartman dairesi' ? 'selected' : '' ?>>Apartman dairesi</option>
                <option value="Müstakil / bahçeli ev" <?= sakaPost('ev_tipi') === 'Müstakil / bahçeli ev' ? 'selected' : '' ?>>Müstakil / bahçeli ev</option>
                <option value="Site içi daire" <?= sakaPost('ev_tipi') === 'Site içi daire' ? 'selected' : '' ?>>Site içi daire</option>
                <option value="Diğer" <?= sakaPost('ev_tipi') === 'Diğer' ? 'selected' : '' ?>>Diğer</option>
            </select>
        </div>

        <div class="form-grup">
            <label for="evde_cocuk_hayvan">Evde çocuk veya başka hayvan var mı? *</label>
            <input type="text" id="evde_cocuk_hayvan" value="<?= $esc(sakaPost('evde_cocuk_hayvan')) ?>" name="evde_cocuk_hayvan" maxlength="150" placeholder="Örn: Çocuk yok, 1 kedi var" required>
        </div>

        <div class="form-grup">
            <label for="deneyim">Daha önce evcil hayvan deneyiminiz oldu mu? *</label>
            <textarea id="deneyim" name="deneyim" rows="3" required maxlength="3000"><?= $esc(sakaPost('deneyim')) ?></textarea>
        </div>

        <div class="form-grup">
            <label for="gerekce">Neden bu hayvanı sahiplenmek istiyorsunuz? *</label>
            <textarea id="gerekce" name="gerekce" rows="4" required maxlength="3000"><?= $esc(sakaPost('gerekce')) ?></textarea>
        </div>

        <div class="form-grup form-onay">
            <label>
                <input type="checkbox" name="kvkk_onay" required>
                <span><a href="aydinlatma.php" target="_blank" rel="noopener">Aydınlatma metnini</a> okudum.</span>
            </label>
        </div>

        <div class="form-butonlar">
            <button type="submit" class="btn-gonder">Başvuruyu Gönder</button>
            <a href="detay.php?id=<?= $ilanId ?>" class="btn-geri">← İlana Dön</a>
        </div>
    </form>
</section>
