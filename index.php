<?php
session_start();
require_once "fonksiyonlar.php";

$arabalar = json_oku("arabalar.json");

// Satış (yalnız giriş yapan üye)
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_SESSION["kullanici"])) {
    foreach ($arabalar as $sira => $araba) {
        if ($araba["id"] === (int) al("sat")) {
            file_put_contents("satislar.txt", satis_satiri(date("Y-m-d"), $araba) . PHP_EOL, FILE_APPEND | LOCK_EX);
            unset($arabalar[$sira]);
            json_yaz("arabalar.json", array_values($arabalar));
            break;
        }
    }
    header("Location: index.php");
    exit;
}

// Arama
$ara = isset($_GET["ara"]) && is_string($_GET["ara"]) ? trim($_GET["ara"]) : "";
if ($ara !== "") {
    $arabalar = array_values(array_filter($arabalar, fn($a) =>
        mb_stripos($a["marka"] . " " . $a["model"] . " " . $a["aciklama"], $ara) !== false));
}

// Sıralama
$sirala = $_GET["sirala"] ?? "";
$karsilastirma = "";
if ($sirala === "artan" || $sirala === "azalan") {
    $azalan = $sirala === "azalan";
    $kontrol = $arabalar;
    usort($kontrol, function ($a, $b) use ($azalan) {
        $fark = (float) $a["fiyat"] <=> (float) $b["fiyat"];
        return $azalan ? -$fark : $fark;
    });
    $arabalar = kabarcik_sirala($arabalar, $azalan);
    $karsilastirma = array_column($arabalar, "id") === array_column($kontrol, "id")
        ? "kabarcik_sirala ve usort aynı sonucu verdi."
        : "kabarcik_sirala ve usort farklı sonuç verdi.";
} elseif ($sirala === "yil") {
    usort($arabalar, fn($a, $b) => $b["yil"] <=> $a["yil"]);
}
$satirlar = file_exists("satislar.txt") ? file("satislar.txt", FILE_IGNORE_NEW_LINES) : [];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Araba Galerisi | Vitrin</title>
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
    <h1>Araba Galerisi</h1>
    <?= menu($_SESSION["kullanici"] ?? "") ?>
    <form method="get" action="index.php">
        <input type="search" name="ara" placeholder="Marka, model ara" value="<?= h($ara) ?>">
        <select name="sirala">
            <option value="">Sıralama seçin</option>
            <?php foreach (["artan" => "Fiyat: düşükten yükseğe", "azalan" => "Fiyat: yüksekten düşüğe", "yil" => "Yıl: yeniden eskiye"] as $deger => $yazi): ?>
                <option value="<?= $deger ?>" <?= $sirala === $deger ? "selected" : "" ?>><?= $yazi ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Uygula</button>
    </form>
    <p><?= $karsilastirma ?></p>
    <?php if (!$arabalar): ?><p>Gösterilecek araba yok.</p><?php endif; ?>

    <?php foreach ($arabalar as $araba): ?>
        <hr>
        <h3><?= h($araba["marka"] . " " . $araba["model"]) ?></h3>
        <p>Yıl: <?= (int) $araba["yil"] ?> | Fiyat: <?= number_format($araba["fiyat"], 0, ",", ".") ?> TL</p>
        <p><?= h($araba["aciklama"]) ?></p>
        <p><a href="hasar.php?id=<?= (int) $araba["id"] ?>">Hasar bilgisi</a></p>
        <?php if (!empty($_SESSION["kullanici"])): ?>
            <form method="post"><button name="sat" value="<?= (int) $araba["id"] ?>">Satıldı olarak kaydet</button></form>
        <?php endif; ?>
    <?php endforeach; ?>
    <hr>
    <p><strong>Toplam satış: <?= number_format(toplam_satis($satirlar), 0, ",", ".") ?> TL</strong></p>
</main>
</body>
</html>
