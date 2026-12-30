<?php
session_start();
require_once "fonksiyonlar.php";

// Koruma: giriş yapmayan bu sayfayı göremez
if (empty($_SESSION["kullanici"])) {
    header("Location: giris.php");
    exit;
}

$mesaj = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $arabalar = json_oku("arabalar.json");
    $yeni = [
        "id" => yeni_id($arabalar),
        "marka" => trim(al("marka")),
        "model" => trim(al("model")),
        "yil" => (int) al("yil"),
        "fiyat" => (float) al("fiyat"),
        "aciklama" => trim(al("aciklama")),
    ];
    if ($yeni["marka"] === "" || $yeni["model"] === "" || $yeni["yil"] < 1900 || $yeni["yil"] > date("Y") + 1 || $yeni["fiyat"] <= 0) {
        $mesaj = "Marka, model, geçerli bir yıl ve fiyat girin.";
    } else {
        $arabalar[] = $yeni;
        $mesaj = json_yaz("arabalar.json", $arabalar) ? "Araba eklendi." : "Araba kaydedilemedi.";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Araba Galerisi | Araba ekle</title>
<style>
    body { margin:0; background:#e8eef5; color:#12263a; font-family:"Segoe UI",Arial,sans-serif; }
    main { max-width:560px; margin:40px auto; background:#fff; padding:24px; border-top:6px solid #1456a0; }
    label { display:block; margin:14px 0 4px; font-weight:600; }
    input { width:100%; box-sizing:border-box; padding:10px; border:1px solid #9db0c5; font:inherit; }
    button { width:100%; margin-top:18px; padding:12px; border:0; background:#1456a0; color:#fff; font:inherit; cursor:pointer; }
    .hata { color:#a11b1b; }
    .tamam { color:#146c2e; font-weight:600; }
</style>
</head>
<body>
<main>
    <?= menu($_SESSION["kullanici"]) ?>
    <h1>Merhaba <?= h($_SESSION["kullanici"]) ?></h1>
    <p class="tamam"><?= h($mesaj) ?></p>
    <form method="post">
        <label>Marka</label><input name="marka" required>
        <label>Model</label><input name="model" required>
        <label>Yıl</label><input name="yil" type="number" required>
        <label>Fiyat (TL)</label><input name="fiyat" type="number" required>
        <label>Açıklama</label><input name="aciklama" required>
        <button type="submit">Araba ekle</button>
    </form>
</main>
</body>
</html>
