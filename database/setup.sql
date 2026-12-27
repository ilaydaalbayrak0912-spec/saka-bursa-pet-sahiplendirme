CREATE DATABASE IF NOT EXISTS saka
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS saka
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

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
  guncellenme_tarihi DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS basvurular (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ilan_id INT NOT NULL,
  ad_soyad VARCHAR(100) NOT NULL,
  eposta VARCHAR(150) NOT NULL,
  telefon VARCHAR(20) NOT NULL,
  ilce VARCHAR(80) NOT NULL,
  mesaj TEXT DEFAULT NULL,
  durum ENUM('beklemede', 'onaylandi', 'reddedildi') NOT NULL DEFAULT 'beklemede',
  olusturulma_tarihi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_basvuru_ilan FOREIGN KEY (ilan_id) REFERENCES ilanlar(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;