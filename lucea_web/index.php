<?php
include 'db.php';
include 'header.php'; 
if (isset($_GET['kategori'])) {
    $kategori = $_GET['kategori'];
    $query = "SELECT * FROM urunler WHERE kategori='$kategori'";
} else {
    $query = "SELECT * FROM urunler";
}
$result = $conn->query($query);


$birinci_renk = '#B69484';
$ikinci_renk = '#8D5353';
$ucuncu_renk = '#552F2F';
$dorduncu_renk = '#35181A';
$arka_renkler = [$birinci_renk, $ikinci_renk, $ucuncu_renk, $dorduncu_renk];
$index = 0;
?>

<html>
<head>
    <title>Lucea</title>
</head>


<body style="margin:0; background-color:#F0EDED; font-family:serif; color:#552F2F;">



    <div style="text-align:center; margin:15px 0;">
        <a href="fondeten.php" style="margin:10px; text-decoration:none; color:#552F2F; border:1px solid #35181A; padding:6px 14px;">FONDETEN</a>
        <a href="rujlar.php" style="margin:10px; text-decoration:none; color:#552F2F; border:1px solid #35181A; padding:6px 14px;">RUJ</a>
        <a href="allik.php" style="margin:10px; text-decoration:none; color:#552F2F; border:1px solid #35181A; padding:6px 14px;">ALLIK</a>
        <a href="maskara.php" style="margin:10px; text-decoration:none; color:#552F2F; border:1px solid #35181A; padding:6px 14px;">MASKARA</a>
        <a href="far.php" style="margin:10px; text-decoration:none; color:#552F2F; border:1px solid #35181A; padding:6px 14px;">FAR PALETİ</a>
        <a href="kontur.php" style="margin:10px; text-decoration:none; color:#552F2F; border:1px solid #35181A; padding:6px 14px;">KONTUR+BRONZER</a>
    </div>

    <div style="text-align:center; margin:30px 0;">
    <img src="resimler/anasayfa.png" alt="Lucea Banner"
         style="width:80%; border:2px solid #35181A; border-radius:5px;">
</div>

    
</body>
</html>



