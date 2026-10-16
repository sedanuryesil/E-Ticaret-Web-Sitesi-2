<?php
require "includes/auth.php";
include "db.php";

$sorgu = mysqli_query(
    $conn,
    "SELECT * FROM siparisler ORDER BY tarih DESC"
);
?>

<html>
<head>
    <title>Siparişler | Lucea</title>
</head>

<body style="margin:0; background-color:#F0EDED; font-family:serif; color:#552F2F;">

<div style="text-align:center; padding:15px 0; border-bottom:2px solid #35181A;">
    <span style="font-size:28px; font-weight:bold;">LUCEA</span>
    <a href="index.php" style="margin-left:40px; text-decoration:none; color:#552F2F;">ANASAYFA</a>
</div>

<h2 style="text-align:center; margin-top:30px;">GELEN SİPARİŞLER</h2>

<table border="1" cellpadding="10" cellspacing="0"
       style="margin:auto; border-collapse:collapse; width:80%; text-align:center;
              color:#552F2F; border:2px solid #35181A;">

    <tr style="background-color:#8D5353; color:white;">
        <th>ID</th>
        <th>Kullanıcı ID</th>
        <th>Ürün Adı</th>
        <th>Miktar</th>
        <th>Fiyat</th>
        <th>Toplam</th>
        <th>Adres</th>
        <th>Tarih</th>
    </tr>

<?php
$var_mi = false;

while ($row = mysqli_fetch_assoc($sorgu)) {
    $var_mi = true;
    echo "
    <tr>
        <td>".$row["id"]."</td>
        <td>".$row["kullanici_id"]."</td>
        <td>".$row["urun_adi"]."</td>
        <td>".$row["miktar"]."</td>
        <td>".$row["fiyat"]." TL</td>
        <td>".$row["toplam"]." TL</td>
        <td>".$row["adres"]."</td>
        <td>".$row["tarih"]."</td>
    </tr>
    ";
}

if (!$var_mi) {
    echo "<tr><td colspan='8'>Henüz sipariş yok 🛍️</td></tr>";
}
?>

</table>

</body>
</html>
