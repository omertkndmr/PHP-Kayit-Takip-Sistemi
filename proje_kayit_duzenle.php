

<?php
session_start();

if (!isset($_SESSION["uye_id"])) {
    header("Location: giris.php");
    exit;
}

require_once "pdo_baglan.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Geçersiz kayıt ID!");
}

$id = (int) $_GET["id"];
$uye_id = $_SESSION["uye_id"];

$sorgu = $pdo->prepare(
    "SELECT * FROM proje_kayitlari WHERE id = ? AND uye_id = ?"
);
$sorgu->execute([$id, $uye_id]);

$kayit = $sorgu->fetch(PDO::FETCH_ASSOC);

if (!$kayit) {
    die("Kayıt bulunamadı veya bu kaydı düzenleme yetkiniz yok!");
}

$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $baslik = trim($_POST["baslik"]);
    $aciklama = trim($_POST["aciklama"]);
    $kategori = trim($_POST["kategori"]);

    if ($baslik == "") {
        $mesaj = "Başlık boş bırakılamaz!";
    } else {

        $guncelle = $pdo->prepare(
            "UPDATE proje_kayitlari
             SET baslik = ?, aciklama = ?, kategori = ?
             WHERE id = ? AND uye_id = ?"
        );

        $guncelle->execute([
            $baslik,
            $aciklama,
            $kategori,
            $id,
            $uye_id
        ]);

        header("Location: proje_kayitlar.php");
        exit;
    }
}
?>


<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Kayıt Güncelle</title>
</head>
<body>

<h2>Kayıt Güncelle</h2>

<p><?= htmlspecialchars($mesaj) ?></p>

<form method="POST">

    <label>Başlık</label><br>
    <input type="text" name="baslik"
    value="<?= htmlspecialchars($kayit['baslik']) ?>" required>
    <br><br>

    <label>Açıklama</label><br>
    <textarea name="aciklama"><?= htmlspecialchars($kayit['aciklama'] ?? '') ?></textarea>
    <br><br>

    <label>Kategori</label><br>
    <input type="text" name="kategori"
    value="<?= htmlspecialchars($kayit['kategori'] ?? '') ?>">
    <br><br>

    <button type="submit">Değişiklikleri Kaydet</button>

</form>

<br>
<a href="proje_kayitlar.php">Kayıtlara Geri Dön</a>

</body>
</html>
