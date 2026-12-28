# Saka – Bursa Pet Sahiplendirme

Bursa'daki sahiplendirme ilanları ve başvuruları için üniversite dönem projesi. Fotoğraflı ilanlar, başvuru formu, kodla durum takibi ve barınak yönetim paneli içerir.

## Windows ve XAMPP ile ilk kurulum

1. GitHub Desktop'ta **File → Clone repository** ile depoyu htdocs dışında, örneğin C:\Projeler\saka klasörüne indirin. PHP 8.x ve pdo_mysql ve mbstring gerekir.
2. XAMPP Control Panel'de Apache ve MySQL'i başlatın. MySQL satırındaki portu kontrol edin. İzzetefe'nin bilgisayarında 3307, standart kurulumda genellikle 3306 kullanılır.
3. [phpMyAdmin](http://localhost/phpmyadmin/) içinde doğru sunucuyu seçin. **İçe aktar** ile database/setup.sql dosyasını çalıştırın. Bu dosya ilk kurulumda tabloları ve örnek ilanları oluşturur. **Tablolar zaten varsa** örneklerin çoğalmaması için sadece saka veritabanında `database/takip.sql` çalıştırın.
4. config/database.example.php dosyasını aynı klasöre database.local.php adıyla kopyalayın. Kendi portunuzu, yerel kullanıcı adınızı ve parolanızı kopyaya girin. Bu dosyayı paylaşmayın.
5. GitHub Desktop'ta **Repository → Show in Explorer** ile depo klasörünü açın. Adres satırına powershell yazıp Enter'a basın. Aşağıdaki komutları depo kökünde çalıştırın.

```powershell
C:\xampp\php\php.exe tests\check.php
New-Item -ItemType Junction -Path C:\xampp\htdocs\saka -Target (Resolve-Path .\public).Path
```

Bağlantı testi saka ve port numarasını göstermeli. İkinci komut yalnızca ilk kurulumda gerekir. Hedef zaten varsa üzerine yazmayın. [Başlangıç sayfasını açın](http://localhost/saka/). Apache yalnızca public klasörünü sunmalı. Fotoğraf yükleme için proje kökündeki storage klasörüne PHP yazabilmeli.

## Yönetim ve kontrol

İlk yöneticiyi depo kökünden bir kez oluşturun. Örnek adresi kendi adresinizle değiştirin.

```powershell
C:\xampp\php\php.exe tools\yonetici.php admin@saka.test
```

Üretilen parolayı güvenli bir yerde saklayın. Komut mevcut hesabı değiştirmez. [Yönetici girişini açın](http://localhost/saka/admin/giris.php). İnternete açarken HTTPS kullanın. Yüklenen fotoğraflar Git ile taşınmaz.

Deneme veritabanında fotoğraflı bir ilan ekleyin. Üç başvuru yapıp her takip kodunu kaydedin. Birini reddedin, diğerini onaylayın. Son başvuru otomatik kapanmalı ve ilan ana sayfadan kalkmalı. [Takip sayfasında](http://localhost/saka/takip.php) üç sonucu kontrol edin. Başvurusu olan ilanlar silinemez.

## Katkı

[Görev dağılımını inceleyin](docs/ekip.md). Yönetici altyapıyı main ile birleştirdikten sonra GitHub Desktop'ta main dalında Fetch origin ve gerekiyorsa Pull origin yapın. Current branch üzerinden kendi dalınıza geçin veya New branch ile oluşturun.

Yalnızca kendi değişikliklerinizi seçin. Yaptığınız işi özetleyerek kendi hesabınızla commit edin. Publish branch veya Push origin ardından Create Pull Request ile main dalına inceleme isteği açın. Birleştirmeyi yöneticiye bırakın.

## Geliştirme

PHP, MySQL veya MariaDB, HTML, CSS ve Vanilla JavaScript kullanıyoruz. Veritabanı gereken PHP dosyalarında app/database.php dosyasını require_once ile yükleyin ve sakaDb() çağırın. Kullanıcı girdileri için PDO hazırlıklı sorgular kullanın.
