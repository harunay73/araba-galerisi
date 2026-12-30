<?php
session_start();
require_once "fonksiyonlar.php";
$kullanici = $eposta = $mesaj = "";
$hatalar = [];
$puan = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kullanici = kullanici_temizle(al("kullanici"));
    $eposta = trim(al("eposta"));
    $sifre = al("sifre");
    $puan = sifre_puani($sifre);

    $uyeler = json_oku("uyeler.json");
    foreach ($uyeler as $uye) {
        if (mb_strtolower($uye["kullanici"]) === mb_strtolower($kullanici)) $hatalar[] = "Bu kullanıcı adı alınmış.";
    }

    if (mb_strlen($kullanici) > 30 || strlen($eposta) > 190) $hatalar[] = "Kullanıcı adı veya e-posta çok uzun.";
    if (mb_strlen($kullanici) < 3) $hatalar[] = "Kullanıcı adı en az 3 harf veya rakam olmalı.";
    if (!filter_var($eposta, FILTER_VALIDATE_EMAIL)) $hatalar[] = "Geçerli bir e-posta adresi yazın.";
    if ($puan < 5) $hatalar[] = "Şifre en az 8 karakter olmalı; büyük harf, küçük harf, rakam ve özel karakter içermeli.";

    if (!$hatalar) {
        $uyeler[] = ["kullanici" => $kullanici, "eposta" => $eposta, "sifre" => password_hash($sifre, PASSWORD_DEFAULT)];
        json_yaz("uyeler.json", $uyeler);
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
    <?= menu($_SESSION["kullanici"] ?? "") ?>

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
