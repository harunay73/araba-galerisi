<?php
function sifre_puani($s) {
    $puan = 0;
    if (mb_strlen($s) >= 8) $puan++;                 // uzunluk
    if (preg_match('/\p{Lu}/u', $s)) $puan++;        // büyük harf
    if (preg_match('/\p{Ll}/u', $s)) $puan++;        // küçük harf
    if (preg_match('/\d/', $s)) $puan++;             // rakam
    if (preg_match('/[^\p{L}\p{N}]/u', $s)) $puan++; // özel karakter
    return $puan;
}

function guc_yazisi($puan) {
    if ($puan <= 2) return "Zayıf";
    if ($puan <= 4) return "Orta";
    return "Güçlü";
}

function kullanici_temizle($ad) {
    $ad = strip_tags(trim($ad));
    return (string) preg_replace('/[^\p{L}\p{N}_]/u', '', $ad); // harf, rakam, _
}

function eposta_maskele($eposta) {
    list($ad, $alan) = explode("@", $eposta);
    return substr($ad, 0, min(2, strlen($ad))) . "***@" . $alan;
}

function al($isim) {
    return isset($_POST[$isim]) && is_string($_POST[$isim]) ? $_POST[$isim] : "";
}

function h($s) {
    return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}

// Kabarcık sıralaması: arabaları fiyata göre sıralar
function kabarcik_sirala($dizi, $azalan = false) {
    $n = count($dizi);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - 1 - $i; $j++) {
            $fark = (float) $dizi[$j]["fiyat"] <=> (float) $dizi[$j + 1]["fiyat"];
            if ($azalan) $fark = -$fark;
            if ($fark > 0) { // yanlış sıradaysa yer değiştir
                $gecici = $dizi[$j];
                $dizi[$j] = $dizi[$j + 1];
                $dizi[$j + 1] = $gecici;
            }
        }
    }
    return $dizi;
}

// Menü, giriş durumuna göre değişir
function menu($kullanici) {
    if ($kullanici === "") {
        return '<p><a href="index.php">Vitrin</a> | <a href="giris.php">Giriş yap</a> | <a href="kayit.php">Kayıt ol</a></p>';
    }
    return '<p><a href="index.php">Vitrin</a> | <a href="araba_ekle.php">Araba ekle</a> | <a href="cikis.php">Çıkış (' . h($kullanici) . ')</a></p>';
}

// Dosya işlemleri
function json_oku($dosya) {
    if (!file_exists($dosya)) return [];
    $veri = json_decode(file_get_contents($dosya), true);
    return is_array($veri) ? $veri : [];
}

function json_yaz($dosya, $veri) {
    $metin = json_encode($veri, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents($dosya, $metin, LOCK_EX) !== false;
}

function yeni_id($liste) {
    return $liste ? max(array_column($liste, "id")) + 1 : 1;
}

// Satış satırı: tarih;marka;model;fiyat
function satis_satiri($tarih, $araba) {
    $temiz = fn($s) => str_replace([";", "\r", "\n"], " ", $s);
    return $tarih . ";" . $temiz($araba["marka"]) . ";" . $temiz($araba["model"]) . ";" . $araba["fiyat"];
}

function toplam_satis($satirlar) {
    $toplam = 0;
    foreach ($satirlar as $satir) {
        $parca = explode(";", trim($satir));
        if (count($parca) === 4) $toplam += (float) $parca[3];
    }
    return $toplam;
}
