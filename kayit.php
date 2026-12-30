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

$kullanici = $eposta = $mesaj = "";
$hatalar = [];
$puan = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kullanici = kullanici_temizle(al("kullanici"));
    $eposta = trim(al("eposta"));
    $sifre = al("sifre");
    $puan = sifre_puani($sifre);

    if (mb_strlen($kullanici) < 3) $hatalar[] = "Kullanıcı adı en az 3 harf veya rakam olmalı.";
    if (!filter_var($eposta, FILTER_VALIDATE_EMAIL)) $hatalar[] = "Geçerli bir e-posta adresi yazın.";
    if ($puan < 5) $hatalar[] = "Şifre en az 8 karakter olmalı; büyük harf, küçük harf, rakam ve özel karakter içermeli.";

    if (!$hatalar) {
        $mesaj = "Hoş geldin, $kullanici! Kayıt e-postan: " . eposta_maskele($eposta);
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Araba Galerisi | Kayıt</title>
<style>
    body { margin:0; background:#e8eef5; color:#12263a; font-family:"Segoe UI",Arial,sans-serif; }
    main { max-width:420px; margin:40px auto; background:#fff; padding:24px; border-top:6px solid #1456a0; }
    label { display:block; margin:14px 0 4px; font-weight:600; }
    input { width:100%; box-sizing:border-box; padding:10px; border:1px solid #9db0c5; font:inherit; }
    button { width:100%; margin-top:18px; padding:12px; border:0; background:#1456a0; color:#fff; font:inherit; cursor:pointer; }
    .hata { color:#a11b1b; }
    .tamam { color:#146c2e; font-weight:600; }
</style>
</head>
<body>
<main>
    <h1>Galeriye kayıt ol</h1>

    <?php if ($mesaj): ?><p class="tamam"><?= h($mesaj) ?></p><?php endif; ?>
    <?php foreach ($hatalar as $hata): ?><p class="hata"><?= h($hata) ?></p><?php endforeach; ?>

    <form method="post" novalidate>
        <label for="kullanici">Kullanıcı adı</label>
        <input id="kullanici" name="kullanici" value="<?= h($kullanici) ?>">
        <label for="eposta">E-posta</label>
        <input id="eposta" name="eposta" type="email" value="<?= h($eposta) ?>">
        <label for="sifre">Şifre</label>
        <input id="sifre" name="sifre" type="password">
        <button type="submit">Kayıt ol</button>
    </form>

    <?php if ($puan !== null): ?>
        <p>Şifre gücü: <strong><?= guc_yazisi($puan) ?></strong> (<?= $puan ?>/5)</p>
    <?php endif; ?>
</main>
</body>
</html>
