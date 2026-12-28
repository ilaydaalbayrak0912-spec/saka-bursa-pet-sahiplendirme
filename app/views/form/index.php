<?php
$ilan_id = isset($_GET['ilan_id']) ? (int)$_GET['ilan_id'] : 1;

$hayvan_adlari = [
    1 => 'Boncuk',
    2 => 'Şans',
    3 => 'Duman',
    4 => 'Fındık',
    5 => 'Pamuk',
    6 => 'Karamel',
    7 => 'Zeytin',
    8 => 'Paşa',
    9 => 'Limon',
    10 => 'Bulut'
];
$hayvan_adi = $hayvan_adlari[$ilan_id] ?? 'Dostumuz';

$basarili = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $basarili = true;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sahiplenme Başvurusu - <?php echo htmlspecialchars($hayvan_adi); ?></title>
    <link rel="stylesheet" href="form.css">
</head>
<body>

<main class="form-sayfa">
    <div class="form-kart">
        <h1><?php echo htmlspecialchars($hayvan_adi); ?> İçin Sahiplenme Başvurusu</h1>

        <?php if ($basarili): ?>
            <div class="durum-mesaj bekliyor">
                <strong>Bekliyor:</strong> Başvurunuz bize ulaştı, barınak ekibi inceliyor.
            </div>
            <a href="../detay/index.php?ilan_id=<?php echo $ilan_id; ?>" class="geri-btn">İlâna Geri Dön</a>
        <?php else: ?>
            <form method="POST" action="">
                <input type="hidden" name="ilan_id" value="<?php echo $ilan_id; ?>">

                <div class="form-grup">
                    <label for="ad_soyad">Ad Soyad *</label>
                    <input type="text" id="ad_soyad" name="ad_soyad" required placeholder="Adınız ve soyadınız">
                </div>

                <div class="form-grup">
                    <label for="telefon">Telefon *</label>
                    <input type="tel" id="telefon" name="telefon" required placeholder="05XX XXX XX XX">
                </div>

                <div class="form-grup">
                    <label for="eposta">E-posta *</label>
                    <input type="email" id="eposta" name="eposta" required placeholder="ornek@mail.com">
                </div>

                <div class="form-grup">
                    <label for="ilce">Bursa İlçesi *</label>
                    <select id="ilce" name="ilce" required>
                        <option value="">İlçe seçiniz</option>
                        <option value="Nilüfer">Nilüfer</option>
                        <option value="Osmangazi">Osmangazi</option>
                        <option value="Yıldırım">Yıldırım</option>
                        <option value="Mudanya">Mudanya</option>
                        <option value="Kestel">Kestel</option>
                        <option value="Gürsu">Gürsu</option>
                        <option value="Diğer">Diğer</option>
                    </select>
                </div>

                <div class="form-grup">
                    <label for="ev_tipi">Ev tipi (apartman / müstakil, bahçeli mi?) *</label>
                    <select id="ev_tipi" name="ev_tipi" required>
                        <option value="">Seçiniz</option>
                        <option value="Apartman dairesi">Apartman dairesi</option>
                        <option value="Müstakil (bahçeli)">Müstakil (bahçeli)</option>
                        <option value="Müstakil (bahçesiz)">Müstakil (bahçesiz)</option>
                    </select>
                </div>

                <div class="form-grup">
                    <label for="cocuk_hayvan">Evde çocuk veya başka hayvan var mı? *</label>
                    <input type="text" id="cocuk_hayvan" name="cocuk_hayvan" required placeholder="Örn: Hayır, yok / 1 kedi var">
                </div>

                <div class="form-grup">
                    <label for="hayvan_deneyimi">Daha önce hayvan baktınız mı? *</label>
                    <select id="hayvan_deneyimi" name="hayvan_deneyimi" required>
                        <option value="">Seçiniz</option>
                        <option value="Evet">Evet, daha önce baktım</option>
                        <option value="Hayır">Hayır, ilk kez sahipleneceğim</option>
                    </select>
                </div>

                <div class="form-grup">
                    <label for="gerekce">Neden onu sahiplenmek istiyorsunuz? *</label>
                    <textarea id="gerekce" name="gerekce" rows="4" required placeholder="Kısaca kendinizden ve neden sahiplenmek istediğinizden bahsedin..."></textarea>
                </div>

                <div class="form-grup onay-alani">
                    <label class="checkbox-label">
                        <input type="checkbox" name="aydinlatma_onay" required>
                        <span>
                            <a href="#" onclick="document.getElementById('aydinlatmaModal').style.display='flex'; return false;">Sahiplendirme Başvurusu Aydınlatma Metni</a>'ni okudum ve anladım. *
                        </span>
                    </label>
                </div>

                <button type="submit" class="gonder-btn">Başvuruyu Gönder</button>
            </form>
        <?php endif; ?>
    </div>
</main>

<!-- Aydınlatma Metni Penceresi (Modal) -->
<div id="aydinlatmaModal" class="modal-arka" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); align-items:center; justify-content:center; padding:16px; z-index:999;">
    <div style="background:#fff; max-width:600px; width:100%; max-height:85vh; overflow-y:auto; padding:24px; border-radius:10px; line-height:1.6;">
        <h2>Sahiplendirme Başvurusu Aydınlatma Metni</h2>
        <p><strong>Veri sorumlusu:</strong> Saka<br>
        <strong>İletişim:</strong> 222503036@ogr.uludag.edu.tr</p>
        <p><strong>İşlenen veriler:</strong> Ad soyad, telefon, e-posta, ilçe, ev tipi, evdeki çocuk ve hayvan bilgisi, hayvan bakma deneyimi ve başvuru gerekçesi.</p>
        <p><strong>İşleme amacı:</strong> Sahiplendirme başvurularının alınması, değerlendirilmesi ve başvuru durumunun yönetilmesi.</p>
        <p><strong>Toplama yöntemi:</strong> Veriler, internet sitesindeki başvuru formu aracılığıyla elektronik ortamda toplanır.</p>
        <p><strong>Hukuki sebep:</strong> KVKK m.5/2 (f), ilgili kişinin temel hak ve özgürlüklerine zarar vermemek kaydıyla meşru menfaat.</p>
        <p><strong>Aktarım:</strong> Veriler pazarlama amacıyla paylaşılmaz veya satılmaz. Sitenin barındırıldığı hizmet sağlayıcının sunucularında saklanabilir.</p>
        <p><strong>Saklama süresi:</strong> Veriler, başvuru süreci için gerekli olan süre boyunca saklanır ve en geç site yayından kaldırıldığında silinir.</p>
        <p><strong>Haklarınız:</strong> KVKK m.11 uyarınca verilerinizin işlenip işlenmediğini öğrenme, bilgi isteme, düzeltilmesini veya silinmesini isteme, aktarıldığı kişileri öğrenme, itiraz etme ve zararınızın giderilmesini talep etme haklarına sahipsiniz. Taleplerinizi yukarıdaki e-posta adresine iletebilirsiniz.</p>
        <button type="button" onclick="document.getElementById('aydinlatmaModal').style.display='none';" style="margin-top:12px; padding:8px 16px; cursor:pointer;">Kapat</button>
    </div>
</div>

</body>
</html>
