<?php
$secili = null;
foreach ($ilanlar as $satir) {
    if ((string)$satir['id'] === ($_GET['duzenle'] ?? '') && $satir['durum'] !== 'sahiplendirildi') $secili = $satir;
}
?>
<section class="card" id="ekle">
<h2><?= $secili ? 'İlanı düzenle' : 'Yeni ilan ekle' ?></h2>
<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf']) ?>">
    <input type="hidden" name="islem" value="<?= $secili ? 'ilan_duzenle' : 'ilan_ekle' ?>">
    <input type="hidden" name="ilan_id" value="<?= (int)($secili['id'] ?? 0) ?>">
    <div class="row-2">
    <?php foreach (['baslik'=>'Hayvanın adı','ilce'=>'İlçe','cins'=>'Cins','yas'=>'Yaş (ör. 5 aylık)'] as $ad=>$etiket): ?>
        <label><?= $etiket ?><input name="<?= $ad ?>" value="<?= e($secili[$ad] ?? '') ?>" <?= in_array($ad,['baslik','ilce'])?'required':'' ?>></label>
    <?php endforeach ?>
    <?php foreach (['tur'=>['kedi','kopek','kus','diger'],'cinsiyet'=>['bilinmiyor','disi','erkek']] as $ad=>$liste): ?>
        <label><?= $ad==='tur'?'Tür':'Cinsiyet' ?>
        <select name="<?= $ad ?>">
        <?php foreach ($liste as $deger): ?>
            <option value="<?= $deger ?>" <?= ($secili[$ad] ?? '')===$deger?'selected':'' ?>><?= $ad==='tur'?turAdi($deger):cinsiyetAdi($deger) ?></option>
        <?php endforeach ?>
        </select></label>
    <?php endforeach ?>
    </div>
    <label>Açıklama<textarea name="aciklama" rows="4" maxlength="5000" required><?= e($secili['aciklama'] ?? '') ?></textarea></label>
    <label>Fotoğraf (JPG, PNG, WebP · en fazla 2 MB) <?= $secili?'· Değiştirmeyecekseniz boş bırakın.':'' ?>
    <input type="file" name="fotograf" accept="image/jpeg,image/png,image/webp" <?= $secili?'':'required' ?>></label>
    <p><button class="btn btn-primary"><?= $secili?'Kaydet':'İlanı yayınla' ?></button>
    <?php if ($secili): ?><a href="panel.php#ilanlar">Vazgeç</a><?php endif ?></p>
</form>
</section>
