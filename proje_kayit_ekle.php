
<?php
require_once "pdo_baglan.php";
session_start();

if (!isset($_SESSION["uye_id"])) {
    header("Location: giris.php");
    exit;
}
$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $baslik = trim($_POST["baslik"]);
    $aciklama = trim($_POST["aciklama"]);
    $kategori = trim($_POST["kategori"]);

    if ($baslik == "") {
        $mesaj = "Başlık boş bırakılamaz!";
    } else {

       
$sql = "INSERT INTO proje_kayitlari
        (uye_id, baslik, aciklama, kategori)
        VALUES (:uye_id, :baslik, :aciklama, :kategori)";

$sorgu = $pdo->prepare($sql);

$sorgu->execute([
    ":uye_id" => $_SESSION["uye_id"],
    ":baslik" => $baslik,
    ":aciklama" => $aciklama,
    ":kategori" => $kategori
]);

$mesaj = "Kayıt başarıyla eklendi!";
    }
}

?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Proje Kayıt Ekle</title>
</head>
<body>

<h2>Yeni Proje Kaydı</h2>

<p><?= htmlspecialchars($mesaj) ?></p>

<form method="POST">

    <input type="text" name="baslik"
    placeholder="Başlık" required>
    <br><br>

    <textarea name="aciklama"
    placeholder="Açıklama"></textarea>
    <br><br>

    <input type="text" name="kategori"
    placeholder="Kategori">
    <br><br>

    <button type="submit">Kaydı Ekle</button>

</form>

</body>
</html>
