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

$arabalar = $baglanti->query("SELECT * FROM arabalar");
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

    <?php while ($araba = $arabalar->fetch_assoc()): ?>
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
    <?php endwhile; ?>
</body>
</html>