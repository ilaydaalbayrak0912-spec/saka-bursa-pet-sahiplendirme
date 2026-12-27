<?php
// Eymen’in örnek ilanları. Gerçek ilanlar hazır olduğunda bu kaynağı değiştirin.
$ornekIlan = static function ($isim, $tur, $cinsiyet, $yas, $bilgi, $hikaye, $resim) {
    $durum = 'Yuva arıyor';
    return compact('isim','tur','cinsiyet','yas','bilgi','hikaye','resim','durum');
};

return [
    $ornekIlan('Boncuk','Kedi','Dişi','1 yaş','Melez (tekir) · Kısırlaştırılmış','Meraklı ve oyuncu Boncuk, pencere kenarında uyuyabileceği sıcak bir yuva arıyor.',5),
    $ornekIlan('Şans','Köpek','Erkek','3 yaş','Melez · Orta boy · Aşıları tam','Enerjik ve insan canlısı Şans, uzun yürüyüşlerde ona eşlik edecek bir aile bekliyor.',6),
    $ornekIlan('Duman','Kedi','Erkek','2 yaş','Melez (gri) · Aşıları tam','Sakin ve uysal Duman, huzurlu bir evin yeni üyesi olmaya hazır.',3),
    $ornekIlan('Fındık','Köpek','Dişi','5 aylık','Melez · Küçük boy · Aşıları devam ediyor','Minik Fındık, sabırla eğitilip sevgiyle büyütüleceği bir yuva arıyor.',4),
    $ornekIlan('Pamuk','Kedi','Dişi','3 yaş','Melez (beyaz) · Kısırlaştırılmış','Kucağı seven, uysal Pamuk, akşamları yanına kıvrılacağı bir aile arıyor.',7),
    $ornekIlan('Karamel','Köpek','Erkek','2 yaş','Golden retriever melezi · Büyük boy · Aşıları tam','Neşeli Karamel top peşinde koşmaya bayılıyor. Hareketli aileler için harika bir arkadaş.',2),
    $ornekIlan('Zeytin','Kedi','Dişi','6 aylık','Melez (siyah) · Aşıları devam ediyor','Minik kâşif Zeytin her kutuya girmeden rahat edemiyor. Oyun dolu bir ev arıyor.',8),
    $ornekIlan('Paşa','Köpek','Erkek','7 yaş','Kangal melezi · Büyük boy · Aşıları tam, kısırlaştırılmış','Olgun ve sakin Paşa, huzurlu yürüyüşleri ve yumuşak bir minderi seviyor.',9),
    $ornekIlan('Limon','Kedi','Erkek','1 yaş','Melez (sarman) · Aşıları tam','Konuşkan Limon sizi kapıda karşılamaya ve gününüzü dinlemeye hazır.',1),
    $ornekIlan('Bulut','Köpek','Dişi','4 yaş','Terrier melezi · Küçük boy · Kısırlaştırılmış','Biraz çekingen Bulut, sabırlı ve sevgi dolu bir ailede açılmayı bekliyor.',10),
];
