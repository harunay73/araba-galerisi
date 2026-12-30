<?php
$baglanti = new mysqli("localhost", "root", "", "araba_galerisi");
$baglanti->set_charset("utf8mb4");

if ($baglanti->connect_error) {
    die("Veritabanına bağlanılamadı: " . $baglanti->connect_error);
}

$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $marka = $_POST["marka"];
    $model = $_POST["model"];
    $yil = (int) $_POST["yil"];
    $fiyat = (float) $_POST["fiyat"];
    $aciklama = $_POST["aciklama"];

    $ekle = $baglanti->prepare(
        "INSERT INTO arabalar (marka, model, yil, fiyat, aciklama) VALUES (?, ?, ?, ?, ?)"
    );
    $ekle->bind_param("ssids", $marka, $model, $yil, $fiyat, $aciklama);

    if ($ekle->execute()) {
        $mesaj = "Araba eklendi.";
    } else {
        $mesaj = "Araba eklenemedi.";
    }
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

// Arama
$ara = isset($_GET["ara"]) && is_string($_GET["ara"]) ? trim($_GET["ara"]) : "";
$kalip = "%" . addcslashes($ara, "%_\\") . "%";
$sorgu = $baglanti->prepare(
    "SELECT * FROM arabalar WHERE CONCAT(marka, ' ', model) LIKE ? OR aciklama LIKE ? ORDER BY id"
);
$sorgu->bind_param("ss", $kalip, $kalip);
$sorgu->execute();
$arabalar = $sorgu->get_result()->fetch_all(MYSQLI_ASSOC);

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
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Araba Galerisi</title>
</head>
<body>
    <h1>Araba Galerisi</h1>
    <p><a href="kayit.php">Kayıt ol</a></p>

    <h2>Yeni Araba Ekle</h2>
    <form method="post">
        <label>Marka: <input type="text" name="marka" required></label><br><br>
        <label>Model: <input type="text" name="model" required></label><br><br>
        <label>Yıl: <input type="number" name="yil" required></label><br><br>
        <label>Fiyat: <input type="number" name="fiyat" step="0.01" required></label><br><br>
        <label>Açıklama: <input type="text" name="aciklama" required></label><br><br>
        <button type="submit">Araba Ekle</button>
    </form>

    <p><?= htmlspecialchars($mesaj) ?></p>
    <hr>

    <h2>Galerideki Arabalar</h2>

    <form method="get" action="index.php">
        <input type="search" name="ara" placeholder="Marka, model ara" value="<?= htmlspecialchars($ara) ?>">
        <select name="sirala">
            <option value="">Sıralama seçin</option>
            <?php foreach (["artan" => "Fiyat: düşükten yükseğe", "azalan" => "Fiyat: yüksekten düşüğe", "yil" => "Yıl: yeniden eskiye"] as $deger => $yazi): ?>
                <option value="<?= $deger ?>" <?= $sirala === $deger ? "selected" : "" ?>><?= $yazi ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Uygula</button>
    </form>
    <p><?= $karsilastirma ?></p>
    <?php if (!$arabalar): ?><p>Aramanıza uyan araba yok.</p><?php endif; ?>

    <?php foreach ($arabalar as $araba): ?>
        <div>
            <h3><?= htmlspecialchars($araba["marka"] . " " . $araba["model"]) ?></h3>
            <p>Yıl: <?= htmlspecialchars($araba["yil"]) ?></p>
            <p>Fiyat: <?= htmlspecialchars($araba["fiyat"]) ?> TL</p>
            <p><?= htmlspecialchars($araba["aciklama"]) ?></p>
            <p>
                <a href="hasar.php?id=<?= (int) $araba["id"] ?>">
                    Hasar bilgisi ekle/görüntüle
                </a>
            </p>
        </div>
        <hr>
    <?php endforeach; ?>
</body>
</html>