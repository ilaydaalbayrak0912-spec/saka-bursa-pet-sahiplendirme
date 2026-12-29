<?php
declare(strict_types=1);
require_once __DIR__.'/../database.php';

function sakaOturum(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
    $_SESSION['jeton'] ??= bin2hex(random_bytes(16));
}

function sakaJetonGecerli(): bool
{
    return is_string($_POST['jeton'] ?? null) && hash_equals($_SESSION['jeton'], $_POST['jeton']);
}

// Başvuruyu doğrular ve kaydeder; hata mesajlarını döndürür (boşsa kaydedildi).
function sakaBasvuruKaydet(int $ilanId): array
{
    if (!sakaJetonGecerli()) return ['Sayfanın süresi doldu. Formu tekrar gönderin.'];
    $alanlar = ['ad_soyad'=>100, 'eposta'=>150, 'telefon'=>20, 'ilce'=>80, 'ev_tipi'=>100,
        'evde_cocuk_hayvan'=>150, 'deneyim'=>2000, 'gerekce'=>2000];
    $veri = [];
    foreach ($alanlar as $ad => $uzunluk) {
        $deger = is_string($_POST[$ad] ?? null) ? trim($_POST[$ad]) : '';
        if ($deger === '' || mb_strlen($deger) > $uzunluk) return ['Tüm zorunlu alanları uygun uzunlukta doldurun.'];
        $veri[$ad] = $deger;
    }
    if (!filter_var($veri['eposta'], FILTER_VALIDATE_EMAIL)) return ['Geçerli bir e-posta adresi yazın.'];
    if (empty($_POST['kvkk_onay'])) return ['Aydınlatma metnini okuduğunuzu işaretleyin.'];
    try {
        $sutunlar = implode(',', array_keys($veri));
        $stmt = sakaDb()->prepare("INSERT INTO basvurular (ilan_id,$sutunlar) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$ilanId, ...array_values($veri)]);
        $_SESSION['basvuru_no'] = (int)sakaDb()->lastInsertId();
    } catch (Throwable $e) {
        return ['Başvurunuz şu anda kaydedilemedi. Daha sonra tekrar deneyin.'];
    }
    return [];
}
