<?php
include "db.php";

$sorgu = "SELECT * FROM urunler WHERE kategori_id=2";
$sonuc = mysqli_query($conn, $sorgu);

$arka_renkler = array('#B69484', '#8D5353', '#552F2F', '#35181A');
$index = 0;
$urun_var_mi = false;
?>

<html>
<head>
<title>Kontur & Bronzer - Lucea</title>
</head>
<body style="margin:0; background-color:#F0EDED; font-family:serif; color:#552F2F;">

<div style="text-align:center; padding:15px 0; border-bottom:2px solid #35181A;">
    <div style="font-size:28px; font-weight:bold;">LUCEA</div>
    <a href="index.php">ANASAYFA</a> |
    <a href="favoriler.php">FAVORİLER</a> |
    <a href="sepet.php">SEPET</a> |
    <a href="iletisim.php">İLETİŞİM</a>
</div>

<h2 style="text-align:center; margin-top:30px;">KONTUR & BRONZER</h2>

<div style="display:flex; justify-content:center; flex-wrap:wrap; margin:20px;">

<?php
while ($row = mysqli_fetch_assoc($sonuc)) {
    $urun_var_mi = true;
    $renk = $arka_renkler[$index % 4];
?>

    <div style="background-color:<?php echo $renk; ?>; border:2px solid #35181A;
                width:180px; height:360px; margin:10px; border-radius:5px;
                color:white; position:relative;">

        <!-- ÜRÜN DETAY -->
        <a href="urun_detay.php?id=<?php echo $row['id']; ?>" style="color:white; text-decoration:none;">
            <div style="text-align:center; margin-top:10px;">
                <img src="<?php echo $row['resim']; ?>" width="120" height="120">
            </div>
            <p style="text-align:center; font-weight:bold;"><?php echo $row['urun_adi']; ?></p>
            <p style="text-align:center;"><?php echo $row['fiyat']; ?> TL</p>
        </a>

        <!-- SEPETE EKLE -->
        <form method="post" action="sepet.php" style="text-align:center;">
            <input type="hidden" name="urun_id" value="<?php echo $row['id']; ?>">
            <button type="submit" name="sepete_ekle"
                style="background-color:white; color:#35181A;
                       border:none; padding:6px 12px;
                       cursor:pointer; font-weight:bold;">
                SEPETE EKLE
            </button>
        </form>

        <!-- FAVORİ -->
        <form method="post" action="favori_ekle.php"
              style="position:absolute; top:5px; right:8px;">
            <input type="hidden" name="urun_id" value="<?php echo $row['id']; ?>">
            <input type="submit" value="♥">
        </form>

    </div>

<?php
    $index++;
}

if (!$urun_var_mi) {
    echo "<p style='text-align:center; color:#35181A;'>Bu kategoride ürün bulunamadı.</p>";
}
?>

</div>
</body>
</html>
