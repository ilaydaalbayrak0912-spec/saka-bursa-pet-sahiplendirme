<main class="wrap saka-form">
    <a href="detay.php?id=<?php echo (int)$ilan['id']; ?>" class="saka-form-geri">← İlan detayına geri dön</a>

    <h1 class="saka-form-baslik">Sahiplenme Başvuru Formu</h1>
    <p class="saka-form-aciklama">Bu form önizleme amaçlıdır. Yalnızca örnek bilgiler kullanın. Başvurular henüz kaydedilmiyor.</p>

    <div class="saka-form-hayvan-ozet">
        <div class="saka-form-hayvan-foto">
            <?php sakaFoto($ilan); ?>
        </div>
        <div class="saka-form-hayvan-bilgi">
            <strong><?php echo htmlspecialchars($ilan['baslik']); ?></strong>
            <span><?php echo htmlspecialchars(turAdi($ilan['tur']) . ' · ' . $ilan['yas']); ?></span>
        </div>
    </div>

    <form method="post" id="sakaBasvuruForm" class="saka-form-kart" novalidate>
        <input type="hidden" name="ilan_id" value="<?php echo (int)$ilan['id']; ?>">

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

        <p><a href="aydinlatma.php" target="_blank" rel="noopener">Aydınlatma metnini oku (yeni sekme)</a></p>
        <div class="saka-form-onay">
            <input type="checkbox" id="aydinlatma" required>
            <label for="aydinlatma">
                Bu önizlemede yalnızca örnek bilgiler kullandım.
            </label>
        </div>
        <span class="saka-form-hata" id="hata-aydinlatma"></span>

        <div class="saka-form-not" id="onizlemeNotu" style="display:none;">
            Önizleme kontrolü başarılı! Gerçek başvuru kaydı, sunucu bağlantısı tamamlandığında alınacaktır.
        </div>

        <button type="submit" class="saka-form-buton">Formu kontrol et</button>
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
        onayHata.textContent = 'Lütfen yalnızca örnek bilgiler kullandığınızı doğrulayın.';
        gecerli = false;
    } else {
        onayHata.textContent = '';
    }

    document.getElementById('onizlemeNotu').style.display = gecerli ? 'block' : 'none';
});
</script>
