<?php
// Geçici önizleme verisi (Eymen'in örnek 01 Boncuk ilanı)
// Gerçek akışta Enes/Semiha sunucu tarafından ilanı doğrulayacak.
$ilanId = isset($_GET['ilan_id']) ? (int)$_GET['ilan_id'] : 1;

$secilenIlan = [
    'id'       => $ilanId,
    'baslik'   => 'Boncuk',
    'tur'      => 'Kedi',
    'yas'      => '1 yaş',
    'fotograf' => '' // Eymen yüklediğinde eklenecek
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sahiplenme Başvuru Formu | Saka – Bursa Pet Sahiplendirme</title>
    <link rel="stylesheet" href="../../../public/assets/css/form.css">
</head>
<body style="margin:0; background:#FFFCF6;">

<main class="wrap saka-form">
    <a href="../detay/index.php?id=<?php echo (int)$secilenIlan['id']; ?>" class="saka-form-geri">← İlan detayına geri dön</a>

    <h1 class="saka-form-baslik">Sahiplenme Başvuru Formu</h1>
    <p class="saka-form-aciklama">Başvurunuz önizleme modundadır. Sunucu bağlantısı tamamlandığında kayıt alınacaktır.</p>

    <div class="saka-form-hayvan-ozet">
        <div class="saka-form-hayvan-foto">
            <?php if (!empty($secilenIlan['fotograf'])): ?>
                <img src="<?php echo htmlspecialchars($secilenIlan['fotograf']); ?>" alt="<?php echo htmlspecialchars($secilenIlan['baslik']); ?>">
            <?php else: ?>
                <span>Fotoğraf</span>
            <?php endif; ?>
        </div>
        <div class="saka-form-hayvan-bilgi">
            <strong><?php echo htmlspecialchars($secilenIlan['baslik']); ?></strong>
            <span><?php echo htmlspecialchars($secilenIlan['tur'] . ' · ' . $secilenIlan['yas']); ?></span>
        </div>
    </div>

    <form id="sakaBasvuruForm" class="saka-form-kart" novalidate>
        <input type="hidden" name="ilan_id" value="<?php echo (int)$secilenIlan['id']; ?>">

        <!-- A. Kişisel Bilgiler -->
        <section class="saka-form-bolum">
            <h2 class="saka-form-bolum-baslik">A. Kişisel Bilgiler</h2>

            <div class="saka-form-grup">
                <label class="saka-form-etiket" for="ad_soyad">Ad soyad *</label>
                <input class="saka-form-input" type="text" id="ad_soyad" name="ad_soyad" required placeholder="Adınız ve soyadınız">
                <span class="saka-form-hata" id="hata-ad_soyad"></span>
            </div>

            <div class="saka-form-satir">
                <div class="saka-form-grup">
                    <label class="saka-form-etiket" for="telefon">Telefon numarası *</label>
                    <input class="saka-form-input" type="tel" id="telefon" name="telefon" required placeholder="05XX XXX XX XX">
                    <span class="saka-form-hata" id="hata-telefon"></span>
                </div>

                <div class="saka-form-grup">
                    <label class="saka-form-etiket" for="eposta">E-posta adresi *</label>
                    <input class="saka-form-input" type="email" id="eposta" name="eposta" required placeholder="ornek@eposta.com">
                    <span class="saka-form-hata" id="hata-eposta"></span>
                </div>
            </div>

            <div class="saka-form-grup">
                <label class="saka-form-etiket" for="ilce">İlçe *</label>
                <input class="saka-form-input" type="text" id="ilce" name="ilce" required placeholder="Örn: Nilüfer, Osmangazi">
                <span class="saka-form-hata" id="hata-ilce"></span>
            </div>
        </section>

        <!-- B. Yaşam Koşulları (Semiha & Enes ile kesinleşecek ek alanlar) -->
        <section class="saka-form-bolum">
            <h2 class="saka-form-bolum-baslik">B. Yaşam Koşulları</h2>

            <div class="saka-form-grup">
                <label class="saka-form-etiket" for="ev_tipi">Ev tipi</label>
                <select class="saka-form-select" id="ev_tipi" name="ev_tipi">
                    <option value="">Seçiniz</option>
                    <option value="apartman">Apartman</option>
                    <option value="mustakil">Müstakil</option>
                </select>
            </div>

            <div class="saka-form-grup">
                <span class="saka-form-etiket">Bahçe var mı?</span>
                <div class="saka-form-secenekler">
                    <label class="saka-form-radyo"><input type="radio" name="bahce_var" value="evet"> Evet</label>
                    <label class="saka-form-radyo"><input type="radio" name="bahce_var" value="hayir"> Hayır</label>
                </div>
            </div>

            <div class="saka-form-grup">
                <span class="saka-form-etiket">Evde çocuk var mı?</span>
                <div class="saka-form-secenekler">
                    <label class="saka-form-radyo"><input type="radio" name="cocuk_var" value="evet"> Evet</label>
                    <label class="saka-form-radyo"><input type="radio" name="cocuk_var" value="hayir"> Hayır</label>
                </div>
            </div>

            <div class="saka-form-grup">
                <span class="saka-form-etiket">Evde başka hayvan var mı?</span>
                <div class="saka-form-secenekler">
                    <label class="saka-form-radyo"><input type="radio" name="baska_hayvan_var" value="evet"> Evet</label>
                    <label class="saka-form-radyo"><input type="radio" name="baska_hayvan_var" value="hayir"> Hayır</label>
                </div>
            </div>
        </section>

        <!-- C. Deneyim ve Başvuru Gerekçesi -->
        <section class="saka-form-bolum">
            <h2 class="saka-form-bolum-baslik">C. Deneyim ve Başvuru Gerekçesi</h2>

            <div class="saka-form-grup">
                <span class="saka-form-etiket">Daha önce hayvan baktın mı?</span>
                <div class="saka-form-secenekler">
                    <label class="saka-form-radyo"><input type="radio" name="deneyim_var" value="evet"> Evet</label>
                    <label class="saka-form-radyo"><input type="radio" name="deneyim_var" value="hayir"> Hayır</label>
                </div>
            </div>

            <div class="saka-form-grup">
                <label class="saka-form-etiket" for="mesaj">Bu hayvanı neden sahiplenmek istiyorsun? *</label>
                <textarea class="saka-form-textarea" id="mesaj" name="mesaj" required placeholder="Kısaca kendinizden ve neden sahiplenmek istediğinizden bahsedin..."></textarea>
                <span class="saka-form-hata" id="hata-mesaj"></span>
            </div>
        </section>

        <div class="saka-form-onay">
            <input type="checkbox" id="aydinlatma" required>
            <label for="aydinlatma">
                <a href="#aydinlatma-metni">Aydınlatma metni</a> (Eymen'den eklenecek) içeriğini okudum ve kabul ediyorum.
            </label>
        </div>
        <span class="saka-form-hata" id="hata-aydinlatma"></span>

        <div class="saka-form-not" id="onizlemeNotu" style="display:none;">
            Önizleme kontrolü başarılı! Gerçek başvuru kaydı, sunucu bağlantısı tamamlandığında alınacaktır.
        </div>

        <button type="submit" class="saka-form-buton">Başvuruyu gönder</button>
    </form>
</main>

<script>
document.getElementById('sakaBasvuruForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const alanlar = [
        { id: 'ad_soyad', mesaj: 'Lütfen ad soyad bilginizi girin.' },
        { id: 'telefon',  mesaj: 'Lütfen telefon numaranızı girin.' },
        { id: 'eposta',   mesaj: 'Lütfen geçerli bir e-posta adresi girin.' },
        { id: 'ilce',     mesaj: 'Lütfen ilçe bilginizi girin.' },
        { id: 'mesaj',    mesaj: 'Lütfen başvuru gerekçenizi yazın.' }
    ];

    let gecerli = true;

    alanlar.forEach(function (alan) {
        const input = document.getElementById(alan.id);
        const hata  = document.getElementById('hata-' + alan.id);
        const deger = input.value.trim();

        if (!deger || (alan.id === 'eposta' && !deger.includes('@'))) {
            hata.textContent = alan.mesaj;
            gecerli = false;
        } else {
            hata.textContent = '';
        }
    });

    const onay = document.getElementById('aydinlatma');
    const onayHata = document.getElementById('hata-aydinlatma');
    if (!onay.checked) {
        onayHata.textContent = 'Devam etmek için aydınlatma metnini onaylamanız gerekir.';
        gecerli = false;
    } else {
        onayHata.textContent = '';
    }

    document.getElementById('onizlemeNotu').style.display = gecerli ? 'block' : 'none';
});
</script>

</body>
</html>
