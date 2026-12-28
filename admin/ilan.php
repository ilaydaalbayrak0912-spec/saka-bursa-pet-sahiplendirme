<?php
function ilanIslemi(PDO $db, string $islem): string
{
    $id = filter_var(sakaPost('ilan_id'), FILTER_VALIDATE_INT);
    if ($islem === 'ilan_sil') {
        $q = $db->prepare("DELETE FROM ilanlar WHERE id=? AND durum <> 'sahiplendirildi'
            AND NOT EXISTS (SELECT 1 FROM basvurular WHERE ilan_id=?)");
        $q->execute([$id,$id]);
        if (!$q->rowCount()) throw new DomainException('Başvurusu olan veya sahiplendirilen ilan silinemez.');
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
    return $islem === 'ilan_ekle' ? 'İlan yayınlandı.' : 'İlan güncellendi.';
}
