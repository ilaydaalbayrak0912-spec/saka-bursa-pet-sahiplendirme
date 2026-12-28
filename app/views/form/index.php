<?php
// $ilan değişkeni ilan-sayfasi.php üzerinden veritabanından gelir.
$esc = static fn($v): string => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$ilanId = (int)($ilan['id'] ?? 0);
?>

<link rel="stylesheet" href="/saka-bursa-pet-sahiplendirme/app/views/form/form.css">

<section class="form-kapsayici">
    <h1><?= $esc($ilan['baslik']) ?> için Sahiplenme Başvurusu</h1>
    <p class="form-alt-baslik">
        <?= $esc($ilan['ilce']) ?> · <?= $esc($ilan['yas'] ?? '') ?> <?= $esc($ilan['cins'] ?? '') ?>
    </p>

    <form action="" method="POST" class="basvuru-formu">
        <input type="hidden" name="ilan_id" value="<?= $ilanId ?>">

        <div class="form-grup">
            <label for="ad_soyad">Ad Soyad *</label>
            <input type="text" id="ad_soyad" name="ad_soyad" maxlength="100" required>
        </div>

        <div class="form-grup">
            <label for="eposta">E-posta *</label>
            <input type="email" id="eposta" name="eposta" maxlength="150" required>
        </div>

        <div class="form-grup">
            <label for="telefon">Telefon *</label>
            <input type="tel" id="telefon" name="telefon" maxlength="20" placeholder="05XX XXX XX XX" required>
        </div>

        <div class="form-grup">
            <label for="ilce">Bursa İlçesi *</label>
            <input type="text" id="ilce" name="ilce" maxlength="80" required>
        </div>

        <div class="form-grup">
            <label for="ev_tipi">Ev Tipi *</label>
            <select id="ev_tipi" name="ev_tipi" required>
                <option value="">Seçiniz...</option>
                <option value="Apartman dairesi">Apartman dairesi</option>
                <option value="Müstakil / bahçeli ev">Müstakil / bahçeli ev</option>
                <option value="Site içi daire">Site içi daire</option>
                <option value="Diğer">Diğer</option>
            </select>
        </div>

        <div class="form-grup">
            <label for="evde_cocuk_hayvan">Evde çocuk veya başka hayvan var mı? *</label>
            <input type="text" id="evde_cocuk_hayvan" name="evde_cocuk_hayvan" maxlength="150" placeholder="Örn: Çocuk yok, 1 kedi var" required>
        </div>

        <div class="form-grup">
            <label for="deneyim">Daha önce evcil hayvan deneyiminiz oldu mu? *</label>
            <textarea id="deneyim" name="deneyim" rows="3" required></textarea>
        </div>

        <div class="form-grup">
            <label for="gerekce">Neden <?= $esc($ilan['baslik']) ?>'ı sahiplenmek istiyorsunuz? *</label>
            <textarea id="gerekce" name="gerekce" rows="4" required></textarea>
        </div>

        <div class="form-grup form-onay">
            <label>
                <input type="checkbox" name="kvkk_onay" required>
                Sahiplendirme Başvurusu Aydınlatma Metni'ni okudum, kabul ediyorum.
            </label>
        </div>

        <div class="form-butonlar">
            <button type="submit" class="btn-gonder">Başvuruyu Gönder</button>
            <a href="ilan.php?id=<?= $ilanId ?>" class="btn-geri">← İlana Dön</a>
        </div>
    </form>
</section>
