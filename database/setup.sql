CREATE DATABASE IF NOT EXISTS saka CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE saka;

CREATE TABLE IF NOT EXISTS kullanicilar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad_soyad VARCHAR(100) NOT NULL,
    eposta VARCHAR(150) NOT NULL UNIQUE,
    sifre VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'editor') NOT NULL DEFAULT 'editor',
    olusturulma_tarihi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ilanlar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    baslik VARCHAR(150) NOT NULL,
    tur ENUM('kedi', 'kopek', 'kus', 'diger') NOT NULL,
    cins VARCHAR(100) DEFAULT NULL,
    yas VARCHAR(50) DEFAULT NULL,
    cinsiyet ENUM('disi', 'erkek', 'bilinmiyor') NOT NULL DEFAULT 'bilinmiyor',
    ilce VARCHAR(80) NOT NULL,
    aciklama TEXT NOT NULL,
    fotograf VARCHAR(255) DEFAULT NULL,
    durum ENUM('aktif', 'sahiplendirildi', 'pasif') NOT NULL DEFAULT 'aktif',
    olusturulma_tarihi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS basvurular (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ilan_id INT NOT NULL,
    ad_soyad VARCHAR(100) NOT NULL,
    eposta VARCHAR(150) NOT NULL,
    telefon VARCHAR(20) NOT NULL,
    ilce VARCHAR(80) NOT NULL,
    ev_tipi VARCHAR(100) NOT NULL,
    evde_cocuk_hayvan VARCHAR(150) NOT NULL,
    deneyim TEXT NOT NULL,
    gerekce TEXT NOT NULL,
    durum ENUM('beklemede', 'onaylandi', 'reddedildi', 'kapandi') NOT NULL DEFAULT 'beklemede',
    olusturulma_tarihi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_basvuru_ilan FOREIGN KEY (ilan_id) REFERENCES ilanlar(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS basvuru_takip (
    basvuru_id INT PRIMARY KEY,
    kod_ozeti CHAR(64) NOT NULL UNIQUE,
    FOREIGN KEY (basvuru_id) REFERENCES basvurular(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Mevcut ilanlara dokunmadan yalnızca boş katalog için örnek ekle.
SET @saka_bos = (SELECT COUNT(*) = 0 FROM ilanlar);
INSERT INTO ilanlar (baslik, tur, cins, yas, cinsiyet, ilce, aciklama, durum)
SELECT 'Boncuk', 'kedi', 'Melez (tekir)', '1 yaş', 'disi', 'Nilüfer', 'Kısırlaştırılmış. Meraklı ve oyuncu Boncuk, pencere kenarında uyuyabileceği sıcak bir yuva arıyor.', 'aktif' WHERE @saka_bos = 1
UNION ALL
SELECT 'Şans', 'kopek', 'Melez (Orta boy)', '3 yaş', 'erkek', 'Osmangazi', 'Aşıları tam. Enerjik ve insan canlısı Şans, uzun yürüyüşlerde ona eşlik edecek bir aile bekliyor.', 'aktif' WHERE @saka_bos = 1
UNION ALL
SELECT 'Duman', 'kedi', 'Melez (gri)', '2 yaş', 'erkek', 'Yıldırım', 'Aşıları tam. Sakin ve uysal Duman, huzurlu bir evin yeni üyesi olmaya hazır.', 'aktif' WHERE @saka_bos = 1
UNION ALL
SELECT 'Fındık', 'kopek', 'Melez (Küçük boy)', '5 aylık', 'disi', 'Nilüfer', 'Aşıları devam ediyor. Minik Fındık, sabırla eğitilip sevgiyle büyütüleceği bir yuva arıyor.', 'aktif' WHERE @saka_bos = 1
UNION ALL
SELECT 'Pamuk', 'kedi', 'Melez (beyaz)', '3 yaş', 'disi', 'Osmangazi', 'Kısırlaştırılmış. Kucağı seven, uysal Pamuk, akşamları yanına kıvrılacağı bir aile arıyor.', 'aktif' WHERE @saka_bos = 1
UNION ALL
SELECT 'Karamel', 'kopek', 'Golden retriever melezi (Büyük boy)', '2 yaş', 'erkek', 'Mudanya', 'Aşıları tam. Neşeli Karamel top peşinde koşmaya bayılıyor. Hareketli aileler için harika bir arkadaş.', 'aktif' WHERE @saka_bos = 1
UNION ALL
SELECT 'Zeytin', 'kedi', 'Melez (siyah)', '6 aylık', 'disi', 'Görükle', 'Aşıları devam ediyor. Minik kâşif Zeytin her kutuya girmeden rahat edemiyor. Oyun dolu bir ev arıyor.', 'aktif' WHERE @saka_bos = 1
UNION ALL
SELECT 'Paşa', 'kopek', 'Kangal melezi (Büyük boy)', '7 yaş', 'erkek', 'Kestel', 'Aşıları tam, kısırlaştırılmış. Olgun ve sakin Paşa, huzurlu yürüyüşleri ve yumuşak bir minderi seviyor.', 'aktif' WHERE @saka_bos = 1
UNION ALL
SELECT 'Limon', 'kedi', 'Melez (sarman)', '1 yaş', 'erkek', 'Nilüfer', 'Aşıları tam. Konuşkan Limon sizi kapıda karşılamaya ve gününüzü dinlemeye hazır.', 'aktif' WHERE @saka_bos = 1
UNION ALL
SELECT 'Bulut', 'kopek', 'Terrier melezi (Küçük boy)', '4 yaş', 'disi', 'Osmangazi', 'Kısırlaştırılmış. Biraz çekingen Bulut, sabırlı ve sevgi dolu bir ailede açılmayı bekliyor.', 'aktif' WHERE @saka_bos = 1;
