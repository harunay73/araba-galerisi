<?php
$baglanti = new mysqli("localhost", "root", "", "araba_galerisi");
$baglanti->set_charset("utf8mb4");

if ($baglanti->connect_error) {
    die("Veritabanına bağlanılamadı.");
}

$araba_id = isset($_POST["araba_id"])
    ? (int) $_POST["araba_id"]
    : (int) ($_GET["id"] ?? 0);

$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tarih = $_POST["hasar_tarihi"];
    $aciklama = $_POST["aciklama"];

    $ekle = $baglanti->prepare(
        "INSERT INTO hasarlar (araba_id, hasar_tarihi, aciklama) VALUES (?, ?, ?)"
    );
    $ekle->bind_param("iss", $araba_id, $tarih, $aciklama);

    if ($ekle->execute()) {
        $mesaj = "Hasar kaydı eklendi.";
    } else {
        $mesaj = "Hasar kaydı eklenemedi.";
    }
}

$sorgu = $baglanti->prepare("SELECT * FROM arabalar WHERE id = ?");
$sorgu->bind_param("i", $araba_id);
$sorgu->execute();
$araba = $sorgu->get_result()->fetch_assoc();

if (!$araba) {
    die("Araba bulunamadı. Araba listesinden tekrar deneyin.");
}

$sorgu = $baglanti->prepare(
    "SELECT * FROM hasarlar WHERE araba_id = ? ORDER BY hasar_tarihi DESC"
);
$sorgu->bind_param("i", $araba_id);
$sorgu->execute();
$hasarlar = $sorgu->get_result();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Araba Hasar Kaydı</title>
</head>
<body>
    <h1><?= htmlspecialchars($araba["marka"] . " " . $araba["model"]) ?> — Hasar Kaydı</h1>

    <h2>Hasar Ekle</h2>
    <form method="post">
        <input type="hidden" name="araba_id" value="<?= $araba_id ?>">
        <label>Hasar tarihi:
            <input type="date" name="hasar_tarihi" required>
        </label><br><br>
        <label>Açıklama:
            <textarea name="aciklama" required></textarea>
        </label><br><br>
        <button type="submit">Hasar Kaydını Ekle</button>
    </form>

    <p><?= htmlspecialchars($mesaj) ?></p>

    <h2>Bu Arabanın Hasar Kayıtları</h2>
    <?php while ($hasar = $hasarlar->fetch_assoc()): ?>
        <p>
            <?= htmlspecialchars($hasar["hasar_tarihi"]) ?> —
            <?= htmlspecialchars($hasar["aciklama"]) ?>
        </p>
    <?php endwhile; ?>

    <p><a href="index.php">Araba listesine dön</a></p>
</body>
</html>