<?php
session_start();
include "db.php";

if (!isset($_SESSION["kullanici_id"])) {
    header("Location: login.php");
    exit;
}

$kullanici_id = $_SESSION["kullanici_id"];
?>

<html>
<head>
    <title>Favoriler | Lucea</title>
</head>

<body style="margin:0; background-color:#F0EDED; font-family:serif; color:#552F2F;">

<div style="text-align:center; padding:15px 0; border-bottom:2px solid #35181A;">
    <span style="font-size:28px; font-weight:bold; margin-right:50px;">LUCEA</span>
    <a href="index.php" style="margin:0 20px; text-decoration:none; color:#552F2F;">ANASAYFA</a> |
    <a href="favoriler.php" style="margin:0 20px; text-decoration:none; color:#552F2F;">FAVORİLER</a> |
    <a href="sepet.php" style="margin:0 20px; text-decoration:none; color:#552F2F;">SEPET</a> |
    <a href="iletisim.php" style="margin:0 20px; text-decoration:none; color:#552F2F;">İLETİŞİM</a>
</div>

<h2 style="text-align:center; margin-top:30px;">FAVORİLERİM</h2>

<div style="display:flex; justify-content:center; flex-wrap:wrap; margin:20px;">
<?php
$sorgu = mysqli_query(
    $conn,
    "SELECT urunler.id, urunler.urun_adi, urunler.fiyat, urunler.resim
     FROM favoriler
     INNER JOIN urunler ON favoriler.urun_id = urunler.id
     WHERE favoriler.kullanici_id=$kullanici_id"
);

$var = false;

while ($row = mysqli_fetch_assoc($sorgu)) {
    $var = true;
    ?>
    <div style="background-color:white; border:2px solid #35181A; width:180px; margin:10px; padding:10px;">
        <a href="urun_detay.php?id=<?php echo $row["id"]; ?>" style="text-decoration:none; color:#552F2F;">
            <img src="<?php echo $row["resim"]; ?>" width="120" height="120"><br>
            <b><?php echo $row["urun_adi"]; ?></b><br>
            <?php echo $row["fiyat"]; ?> TL
        </a>

        <form method="post" action="favori_sil.php" style="margin-top:10px;">
            <input type="hidden" name="urun_id" value="<?php echo $row["id"]; ?>">
            <button type="submit" name="favori_sil">Kaldır</button>
        </form>
    </div>
    <?php
}

if (!$var) {
    echo "<p>Henüz favori ürününüz yok</p>";
}
?>
</div>

</body>
</html>
