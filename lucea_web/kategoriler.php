<?php
include "db.php";
include "header.php";

if (!isset($_GET["id"])) {
    echo "Kategori seçilmedi.";
    exit;
}

$kategori_id = (int)$_GET["id"];

/* Kategori adını al */
$kategori_sorgu = mysqli_query(
    $conn,
    "SELECT kategori_adi FROM kategoriler WHERE id=$kategori_id"
);

$kategori = mysqli_fetch_assoc($kategori_sorgu);

if (!$kategori) {
    echo "Kategori bulunamadı.";
    exit;
}

echo "<h2>".$kategori["kategori_adi"]." Ürünleri</h2>";

/* Ürünleri al */
$urun_sorgu = mysqli_query(
    $conn,
    "SELECT * FROM urunler WHERE kategori_id=$kategori_id"
);

$var_mi = false;

while ($urun = mysqli_fetch_assoc($urun_sorgu)) {
    $var_mi = true;
    echo "
    <div style='border:1px solid black; padding:10px; margin:5px;'>
        <h4>".$urun["urun_adi"]."</h4>
        <p>".$urun["aciklama"]."</p>
        <p>Fiyat: ".$urun["fiyat"]." ₺</p>
        <a href='urun_detay.php?id=".$urun["id"]."'>Detay</a>
    </div>
    ";
}

if (!$var_mi) {
    echo "Bu kategoride ürün yok.";
}
?>
