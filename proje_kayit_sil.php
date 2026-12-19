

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
    "DELETE FROM proje_kayitlari WHERE id = ? AND uye_id = ?"
);

$sorgu->execute([$id, $uye_id]);

header("Location: proje_kayitlar.php");
exit;

?>
