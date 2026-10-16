<?php
session_start();
include "db.php";

if (!isset($_SESSION["kullanici_id"])) {
    header("Location: login.php");
    exit;
}

$kullanici_id = $_SESSION["kullanici_id"];

/* SEPETE EKLE */
if (isset($_POST["sepete_ekle"])) {
    $urun_id = (int)$_POST["urun_id"];

    $kontrol = mysqli_query(
        $conn,
        "SELECT * FROM sepet 
         WHERE kullanici_id=$kullanici_id AND urun_id=$urun_id"
    );

    $row = mysqli_fetch_assoc($kontrol);

    if ($row) {
        $yeni = $row["miktar"] + 1;
        mysqli_query(
            $conn,
            "UPDATE sepet SET miktar=$yeni WHERE id=".$row["id"]
        );
    } else {
        mysqli_query(
            $conn,
            "INSERT INTO sepet (kullanici_id, urun_id, miktar)
             VALUES ($kullanici_id, $urun_id, 1)"
        );
    }

    header("Location: sepet.php");
    exit;
}

/* SEPETTEN SİL */
if (isset($_POST["sepetten_sil"])) {
    $urun_id = (int)$_POST["urun_id"];
    mysqli_query(
        $conn,
        "DELETE FROM sepet 
         WHERE kullanici_id=$kullanici_id AND urun_id=$urun_id"
    );
    header("Location: sepet.php");
    exit;
}
?>

<html>
<head>
    <title>Sepet | Lucea</title>
</head>

<body style="margin:0; background-color:#F0EDED; font-family:serif; color:#552F2F;">

<h2 style="text-align:center; margin-top:30px;">SEPETİM</h2>

<div style="display:flex; justify-content:center; flex-wrap:wrap; margin:20px;">

<?php
$liste = mysqli_query(
    $conn,
    "SELECT sepet.urun_id, sepet.miktar, urunler.urun_adi, urunler.fiyat, urunler.resim
     FROM sepet
     INNER JOIN urunler ON sepet.urun_id = urunler.id
     WHERE sepet.kullanici_id=$kullanici_id"
);

$toplam = 0;

while ($row = mysqli_fetch_assoc($liste)) {
    $toplam += $row["fiyat"] * $row["miktar"];
    ?>
    <div style="background:white; border:2px solid #35181A; width:200px; margin:10px; padding:10px;">
        <img src="<?php echo $row["resim"]; ?>" width="150"><br>
        <b><?php echo $row["urun_adi"]; ?></b><br>
        Fiyat: <?php echo $row["fiyat"]; ?> TL<br>
        Miktar: <?php echo $row["miktar"]; ?><br>

        <form method="post">
            <input type="hidden" name="urun_id" value="<?php echo $row["urun_id"]; ?>">
            <button type="submit" name="sepetten_sil">Sil</button>
        </form>
    </div>
    <?php
}

if ($toplam == 0) {
    echo "<p>Sepetiniz boş 🛒</p>";
}
?>

</div>

<p style="text-align:center; font-size:20px; font-weight:bold;">
    Toplam Tutar: <?php echo $toplam; ?> TL
</p>

<?php if ($toplam > 0): ?>
<div style="text-align:center; margin-bottom:30px;">
    <form action="odeme.php" method="post">
        <input type="hidden" name="toplam" value="<?php echo $toplam; ?>">
        <button type="submit"
            style="background-color:#35181A; color:white;
                   padding:10px 25px; border:none; font-size:16px; cursor:pointer;">
            ÖDEMENİ ONAYLA
        </button>
    </form>
</div>
<?php endif; ?>

</body>
</html>
