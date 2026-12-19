


<?php
session_start();

if (!isset($_SESSION["uye_id"])) {
    header("Location: giris.php");
    exit;
}

require_once "pdo_baglan.php";

$arama = $_GET["arama"] ?? "";
$kategori = $_GET["kategori"] ?? "";
$siralama = $_GET["siralama"] ?? "yeni";
$sql = "SELECT * FROM proje_kayitlari
      WHERE uye_id = :uye_id
AND baslik LIKE :arama";

if ($kategori != "") {
    $sql .= " AND kategori = :kategori";
}



if ($siralama == "baslik") {
    $sql .= " ORDER BY baslik ASC";
} elseif ($siralama == "eski") {
    $sql .= " ORDER BY id ASC";
} else {
    $sql .= " ORDER BY id DESC";
}

$sorgu = $pdo->prepare($sql);

$parametreler = [
    ":uye_id" => $_SESSION["uye_id"],
    ":arama" => "%" . $arama . "%"
];

if ($kategori != "") {
    $parametreler[":kategori"] = $kategori;
}

$sorgu->execute($parametreler);

$kayitlar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>



<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Proje Kayıtları</title>

<style>
body {
    font-family: Arial;
    background: #f5f5f5;
    padding: 30px;
}

h2 {
    color: #8b4513;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

th, td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: left;
}

th {
    background: #8b4513;
    color: white;
}
</style>
</head>

<body>

<h2>Proje Kayıt Listesi</h2>

<form method="GET">
    <input
        type="text"
        name="arama"
        placeholder="Başlığa göre ara..."
        value="<?= htmlspecialchars($arama) ?>"
    >
<select name="kategori">
    <option value="">Tüm Kategoriler</option>

    <option value="Deneme"
        <?= $kategori == "Deneme" ? "selected" : "" ?>>
        Deneme
    </option>
</select>
<select name="siralama">
    <option value="yeni"
        <?= $siralama == "yeni" ? "selected" : "" ?>>
        En Yeni
    </option>

    <option value="eski"
        <?= $siralama == "eski" ? "selected" : "" ?>>
        En Eski
    </option>

    <option value="baslik"
        <?= $siralama == "baslik" ? "selected" : "" ?>>
        Başlığa Göre
    </option>
</select>
    <button type="submit">ARA</button>

    <a href="proje_kayitlar.php">Temizle</a>
</form>

<br>


<table>
<tr>
    <th>ID</th>
    <th>Başlık</th>
    <th>Açıklama</th>
    <th>Kategori</th>
    <th>Durum</th>
    <th>Tarih</th>
    <th>İşlemler</th>
</tr>

<?php foreach ($kayitlar as $kayit): ?>

<tr>
    <td><?= htmlspecialchars($kayit["id"]) ?></td>
    <td><?= htmlspecialchars($kayit["baslik"]) ?></td>
    <td><?= htmlspecialchars($kayit["aciklama"] ?? "") ?></td>
    <td><?= htmlspecialchars($kayit["kategori"] ?? "") ?></td>
    <td><?= htmlspecialchars($kayit["durum"]) ?></td>
    <td><?= htmlspecialchars($kayit["tarih"]) ?></td>
    <td>
    <a href="proje_kayit_duzenle.php?id=<?= $kayit['id'] ?>">Düzenle</a>

    |

    <a href="proje_kayit_sil.php?id=<?= $kayit['id'] ?>"
       onclick="return confirm('Bu kaydı silmek istediğinize emin misiniz?')">
       Sil
    </a>
</td>
</tr>

<?php endforeach; ?>

</table>

</body>
</html>
