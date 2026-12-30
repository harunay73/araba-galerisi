<?php
session_start();
require_once "fonksiyonlar.php";

$id = (int) ($_GET["id"] ?? 0);
$araba = null;
foreach (json_oku("arabalar.json") as $a) {
    if ($a["id"] === $id) $araba = $a;
}
if (!$araba) {
    header("Location: index.php");
    exit;
}

$hasarlar = json_oku("hasarlar.json");
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_SESSION["kullanici"]) && trim(al("aciklama")) !== "" && al("tarih") !== "") {
    $hasarlar[] = ["araba_id" => $id, "tarih" => al("tarih"), "aciklama" => trim(al("aciklama"))];
    json_yaz("hasarlar.json", $hasarlar);
    header("Location: hasar.php?id=$id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Araba Galerisi | Hasar</title>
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
    <?= menu($_SESSION["kullanici"] ?? "") ?>
    <h1><?= h($araba["marka"] . " " . $araba["model"]) ?>: hasar kayıtları</h1>
    <?php foreach ($hasarlar as $kayit): if ($kayit["araba_id"] !== $id) continue; ?>
        <p><?= h($kayit["tarih"]) ?>: <?= h($kayit["aciklama"]) ?></p>
    <?php endforeach; ?>
    <?php if (!empty($_SESSION["kullanici"])): ?>
        <form method="post">
            <label>Tarih</label><input name="tarih" type="date" required>
            <label>Açıklama</label><input name="aciklama" required>
            <button type="submit">Hasar ekle</button>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
