<?php
session_start();
include "db.php";

$logged = isset($_SESSION["kullanici_id"]);

if (!isset($_GET["id"])) {
    die("Ürün bulunamadı!");
}

$urun_id = (int)$_GET["id"];
if ($urun_id <= 0) {
    die("Ürün bulunamadı!");
}

$sorgu = mysqli_query(
    $conn,
    "SELECT * FROM urunler WHERE id=$urun_id LIMIT 1"
);

$urun = mysqli_fetch_assoc($sorgu);

if (!$urun) {
    die("Ürün bulunamadı!");
}
?>

<html>
<head>
    <title><?php echo htmlspecialchars($urun["urun_adi"]); ?> | Lucea</title>
</head>

<body style="margin:0; background-color:#F0EDED; font-family:serif; color:#552F2F;">

<div style="text-align:center; padding:15px 0; border-bottom:2px solid #35181A;">
    <span style="font-size:28px; font-weight:bold; margin-right:50px;">LUCEA</span>
    <a href="index.php" style="margin:0 20px; text-decoration:none; color:#552F2F;">ANASAYFA</a> |
    <a href="favoriler.php" style="margin:0 20px; text-decoration:none; color:#552F2F;">FAVORİLER</a> |
    <a href="sepet.php" style="margin:0 20px; text-decoration:none; color:#552F2F;">SEPET</a> |
    <a href="iletisim.php" style="margin:0 20px; text-decoration:none; color:#552F2F;">İLETİŞİM</a>
</div>

<div style="display:flex; justify-content:center; gap:40px; margin:40px;">

    <div style="background-color:white; border:2px solid #35181A; padding:20px; border-radius:10px;">
        <img src="<?php echo $urun["resim"]; ?>" width="300" height="300" style="object-fit:cover;">
    </div>

    <div style="max-width:400px;">
        <h2><?php echo $urun["urun_adi"]; ?></h2>
        <p><?php echo $urun["aciklama"]; ?></p>
        <h3><?php echo $urun["fiyat"]; ?> TL</h3>
        <p><b>Stok:</b> <?php echo $urun["stok"]; ?> adet</p>

        <?php if ($logged): ?>
            <form method="POST" action="sepet.php">
                <input type="hidden" name="urun_id" value="<?php echo $urun["id"]; ?>">
                <button type="submit" name="sepete_ekle"
                        style="background-color:#552F2F; color:white; padding:10px 20px; border:none;">
                    SEPETE EKLE
                </button>
            </form>

            <form method="POST" action="favori_ekle.php">
                <input type="hidden" name="urun_id" value="<?php echo $urun["id"]; ?>">
                <button type="submit" name="favori_ekle"
                        style="background:none; border:none; font-size:28px;">♥</button>
            </form>
        <?php else: ?>
            <a href="login.php"
               style="background-color:#552F2F; color:white; padding:10px 20px; text-decoration:none;">
               GİRİŞ YAP
            </a>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
