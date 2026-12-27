<main class="wrap preview">
    <a href="<?= $form ? 'detay.php?id='.$id : './#ilanlar' ?>">← <?= $form ? 'İlana dön' : 'İlanlara dön' ?></a>
    <div class="preview-grid">
        <?php sakaFoto($ilan); ?>
        <section>
            <strong><?= $form ? 'BAŞVURU ÖNİZLEMESİ' : 'YUVA ARIYOR' ?></strong>
            <h1><?= metin($ilan['baslik']) ?></h1>
            <p><?= metin(implode(' · ', array_filter([turAdi($ilan['tur']), $ilan['cins'], $ilan['yas'], cinsiyetAdi($ilan['cinsiyet']), $ilan['ilce']]))) ?></p>
            <?php if ($form): ?>
                <p>Seçtiğin ilan numarası <b>#<?= $id ?></b></p>
                <p>Başvurular henüz açılmadı. Bu önizlemede kişisel bilgi alınmıyor.</p>
                <a href="./#ilanlar">Diğer ilanları gör</a>
            <?php else: ?>
                <p><?= metin($ilan['aciklama']) ?></p>
                <a class="action" href="basvuru.php?ilan_id=<?= $id ?>">Başvuruyu önizle →</a>
            <?php endif ?>
            <p class="notice">Örnek ilan · Görsel temsilidir.</p>
        </section>
    </div>
</main>
