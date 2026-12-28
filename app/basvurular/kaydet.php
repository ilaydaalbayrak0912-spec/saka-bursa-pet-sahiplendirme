<?php
function basvuruKaydet(int $id): string
{
    istekKontrol();
    if (sakaPost('ilan_id') !== (string)$id || !hash_equals($_SESSION['form'][$id] ?? '-', sakaPost('form_kodu'))
        || !isset($_SESSION['form'][$id])) {
        throw new DomainException('Form geçersiz veya daha önce gönderilmiş. Sayfayı yenileyin.');
    }
    $alanlar = ['ad_soyad'=>100,'eposta'=>150,'telefon'=>20,'ilce'=>80,
        'ev_tipi'=>100,'evde_cocuk_hayvan'=>150,'deneyim'=>3000,'gerekce'=>3000];
    $v = [];
    foreach ($alanlar as $alan=>$sinir) {
        $v[$alan] = sakaPost($alan);
        if ($v[$alan] === '' || !mb_check_encoding($v[$alan], 'UTF-8') || mb_strlen($v[$alan]) > $sinir) {
            throw new DomainException('Tüm alanları doldurun. Uzun metinler en fazla 3000 karakter olabilir.');
        }
    }
    if (!filter_var($v['eposta'], FILTER_VALIDATE_EMAIL)) throw new DomainException('E-posta adresini kontrol edin.');
    if (!preg_match('/^(?:\+90|90|0)?[2-5][0-9]{9}$/D', preg_replace('/[ ()-]/', '', $v['telefon']))) {
        throw new DomainException('Telefon numaranızı alan koduyla girin.');
    }
    if (!in_array($v['ev_tipi'], ['Apartman dairesi','Müstakil / bahçeli ev','Site içi daire','Diğer'], true)
        || sakaPost('kvkk_onay') !== 'on') throw new DomainException('Ev tipini seçin ve aydınlatma metnini okuduğunuzu doğrulayın.');

    $db = sakaDb();
    $kod = bin2hex(random_bytes(16));
    $db->beginTransaction();
    try {
        // Onay ve başvuru işlemleri aynı ilan satırını kilitler.
        $q = $db->prepare('SELECT durum FROM ilanlar WHERE id=? FOR UPDATE');
        $q->execute([$id]);
        if ($q->fetchColumn() !== 'aktif') throw new DomainException('Bu ilan artık başvuru almıyor.');
        $q = $db->prepare("INSERT INTO basvurular
          (ilan_id,ad_soyad,eposta,telefon,ilce,ev_tipi,evde_cocuk_hayvan,deneyim,gerekce,durum)
          VALUES (?,?,?,?,?,?,?,?,?,'beklemede')");
        $q->execute([$id, ...array_values($v)]);
        $db->prepare('INSERT INTO basvuru_takip (basvuru_id,kod_ozeti) VALUES (?,?)')
            ->execute([$db->lastInsertId(), hash('sha256',$kod)]);
        $db->commit();
        unset($_SESSION['form'][$id]);
        return $kod;
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        throw $e;
    }
}
