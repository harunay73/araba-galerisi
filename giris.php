<?php
session_start();
require_once "fonksiyonlar.php";

$kullanici = $hata = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kullanici = kullanici_temizle(al("kullanici"));

    foreach (json_oku("uyeler.json") as $uye) {
        if ($uye["kullanici"] === $kullanici && password_verify(al("sifre"), $uye["sifre"])) {
            session_regenerate_id(true);
            $_SESSION["kullanici"] = $uye["kullanici"];
            header("Location: araba_ekle.php");
            exit;
        }
    }
    $hata = "Kullanıcı adı veya şifre yanlış.";
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Araba Galerisi | Giriş</title>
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
    <h1>Giriş yap</h1>
    <?= menu($_SESSION["kullanici"] ?? "") ?>
    <p class="hata"><?= h($hata) ?></p>
    <form method="post">
        <label for="kullanici">Kullanıcı adı</label>
        <input id="kullanici" name="kullanici" value="<?= h($kullanici) ?>" required>
        <label for="sifre">Şifre</label>
        <input id="sifre" name="sifre" type="password" required>
        <button type="submit">Giriş yap</button>
    </form>
</main>
</body>
</html>
