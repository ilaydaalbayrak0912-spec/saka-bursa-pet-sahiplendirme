<?php
// Sadece bu panelin ürettiği ve artık kullanılmayan yüklemeleri temizle.
function eskiFotografiTemizle(PDO $db, ?string $ad): void
{
    if (!$ad || !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $ad)) return;
    try {
        $q = $db->prepare('SELECT 1 FROM ilanlar WHERE fotograf=? LIMIT 1');
        $q->execute([$ad]);
        $yol = __DIR__.'/../storage/'.$ad;
        if (!$q->fetchColumn() && is_file($yol) && !@unlink($yol)) {
            error_log('Eski ilan fotoğrafı silinemedi.');
        }
    } catch (PDOException $e) {
        error_log('Eski ilan fotoğrafının kullanımı kontrol edilemedi.');
    }
}

function ilanIslemi(PDO $db, string $islem): string
{
    $id = filter_var(sakaPost('ilan_id'), FILTER_VALIDATE_INT);
    if ($islem === 'ilan_sil') {
        $db->beginTransaction();
        $q = $db->prepare('SELECT fotograf FROM ilanlar WHERE id=? FOR UPDATE');
        $q->execute([$id]);
        $onceki = $q->fetchColumn();
        $q = $db->prepare("DELETE FROM ilanlar WHERE id=? AND durum <> 'sahiplendirildi'
            AND NOT EXISTS (SELECT 1 FROM basvurular WHERE ilan_id=?)");
        $q->execute([$id,$id]);
        if (!$q->rowCount()) throw new DomainException('Başvurusu olan veya sahiplendirilen ilan silinemez.');
        $db->commit();
        eskiFotografiTemizle($db, $onceki ?: null);
        return 'İlan silindi.';
    }
    if (!in_array($islem,['ilan_ekle','ilan_duzenle'],true)) throw new DomainException('Geçersiz işlem.');
    $v = [];
    foreach (['baslik'=>150,'tur'=>10,'cins'=>100,'yas'=>50,'cinsiyet'=>15,'ilce'=>80,'aciklama'=>5000] as $ad=>$sinir) {
        $v[$ad] = sakaPost($ad);
        if (mb_strlen($v[$ad]) > $sinir) throw new DomainException('İlan metni çok uzun.');
    }
    if (!$v['baslik'] || !$v['ilce'] || !$v['aciklama']
        || !in_array($v['tur'],['kedi','kopek','kus','diger'],true)
        || !in_array($v['cinsiyet'],['disi','erkek','bilinmiyor'],true)) {
        throw new DomainException('Zorunlu ilan bilgilerini kontrol edin.');
    }
    $db->beginTransaction();
    $foto = null;
    if ($islem === 'ilan_duzenle') {
        $q = $db->prepare('SELECT * FROM ilanlar WHERE id=? FOR UPDATE');
        $q->execute([$id]);
        $eski = $q->fetch();
        if (!$eski || $eski['durum']==='sahiplendirildi') throw new DomainException('Bu ilan değiştirilemez.');
        $foto = $eski['fotograf'];
        // Örnek fotoğraflar başlangıçta hayvanın adına göre bulunur.
        if (!$foto && $eski['baslik'] !== $v['baslik']) {
            $foto = sakaFotograflar($eski)[0] ?? null;
        }
    }
    $f = $_FILES['fotograf'] ?? null;
    if ($f && $f['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2097152) {
            throw new DomainException('Fotoğraf yüklenemedi. En fazla 2 MB kullanın.');
        }
        $tmp = $f['tmp_name'];
        $boyut = @getimagesize($tmp);
        $uzanti = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$boyut['mime'] ?? ''] ?? null;
        if (!$uzanti || $boyut[0]*$boyut[1] > 24000000) throw new DomainException('Geçerli bir JPG, PNG veya WebP yükleyin.');
        $dizin = __DIR__.'/../storage';
        if (!is_dir($dizin) && !mkdir($dizin,0750,true)) throw new DomainException('Fotoğraf klasörü yazılamıyor.');
        $foto = bin2hex(random_bytes(16)).'.'.$uzanti;
        if (!move_uploaded_file($tmp,$dizin.'/'.$foto)) throw new DomainException('Fotoğraf kaydedilemedi.');
    } elseif ($islem === 'ilan_ekle') {
        throw new DomainException('Yeni ilan için fotoğraf seçin.');
    }
    $degerler = [...array_values($v), $foto];
    if ($islem === 'ilan_ekle') {
        $db->prepare('INSERT INTO ilanlar (baslik,tur,cins,yas,cinsiyet,ilce,aciklama,fotograf)
            VALUES (?,?,?,?,?,?,?,?)')->execute($degerler);
    } else {
        $db->prepare('UPDATE ilanlar SET baslik=?,tur=?,cins=?,yas=?,cinsiyet=?,ilce=?,aciklama=?,fotograf=? WHERE id=?')
            ->execute([...$degerler,$id]);
    }
    $db->commit();
    if (isset($eski) && $eski['fotograf'] !== $foto) {
        eskiFotografiTemizle($db, $eski['fotograf']);
    }
    return $islem === 'ilan_ekle' ? 'İlan yayınlandı.' : 'İlan güncellendi.';
}
