<?php
require_once "fonksiyonlar.php";

$_POST["ad"] = "Ali"; // al() testi için
$arabalar = [["fiyat" => 2], ["fiyat" => 3], ["fiyat" => 1]];

$gecici = tempnam(sys_get_temp_dir(), "t"); // deneme dosyası, gerçek veriye dokunmaz
$araba = ["marka" => "Fiat", "model" => "Egea", "fiyat" => 100];

// [test, bulunan sonuç, beklenen sonuç]
$testler = [
    ['sifre_puani("abc")', sifre_puani("abc"), 1],
    ['sifre_puani("Galeri2026!")', sifre_puani("Galeri2026!"), 5],
    ['guc_yazisi(1)', guc_yazisi(1), "Zayıf"],
    ['guc_yazisi(3)', guc_yazisi(3), "Orta"],
    ['guc_yazisi(5)', guc_yazisi(5), "Güçlü"],
    ['kullanici_temizle(" ali_34 ")', kullanici_temizle(" ali_34 "), "ali_34"],
    ['kullanici_temizle("<b>Ayşe</b>!")', kullanici_temizle("<b>Ayşe</b>!"), "Ayşe"],
    ['eposta_maskele("ali@example.com")', eposta_maskele("ali@example.com"), "al***@example.com"],
    ['eposta_maskele("a@x.com")', eposta_maskele("a@x.com"), "a***@x.com"],
    ['al("ad")', al("ad"), "Ali"],
    ['al("yok")', al("yok"), ""],
    ['h("<b>")', h("<b>"), "&lt;b&gt;"],
    ['h(\'"a"\')', h('"a"'), "&quot;a&quot;"],
    ['array_column(kabarcik_sirala($arabalar), "fiyat")', array_column(kabarcik_sirala($arabalar), "fiyat"), [1, 2, 3]],
    ['array_column(kabarcik_sirala($arabalar, true), "fiyat")', array_column(kabarcik_sirala($arabalar, true), "fiyat"), [3, 2, 1]],
    ['str_contains(menu(""), "giris.php")', str_contains(menu(""), "giris.php"), true],
    ['str_contains(menu("ali"), "cikis.php")', str_contains(menu("ali"), "cikis.php"), true],
    ['json_yaz', json_yaz($gecici, [["id" => 4]]), true],
    ['json_yaz sonra json_oku', json_oku($gecici), [["id" => 4]]],
    ['json_oku (olmayan dosya)', json_oku("yok.json"), []],
    ['json_yaz (boş liste)', json_yaz($gecici, []), true],
    ['yeni_id (boş liste)', yeni_id([]), 1],
    ['yeni_id', yeni_id([["id" => 4]]), 5],
    ['satis_satiri', satis_satiri("2026-12-30", $araba), "2026-12-30;Fiat;Egea;100"],
    ['satis_satiri (; temizlenir)', satis_satiri("2026-12-30", ["marka" => "A;B", "model" => "C", "fiyat" => 5]), "2026-12-30;A B;C;5"],
    ['toplam_satis (boş)', toplam_satis([]), 0],
    ['toplam_satis', toplam_satis(["t;a;b;100", "t;c;d;50"]), 150.0],
];
unlink($gecici);

echo '<meta charset="UTF-8"><h1>Testler</h1>';
$gecen = 0;
foreach ($testler as [$ad, $sonuc, $beklenen]) {
    $tamam = $sonuc === $beklenen;
    if ($tamam) $gecen++;
    echo "<div>" . ($tamam ? "✓" : "✗") . " " . h($ad) . "</div>";
}
echo "<p><strong>$gecen / " . count($testler) . " test geçti</strong></p>";
