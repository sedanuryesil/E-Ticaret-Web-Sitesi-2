<?php
require 'includes/auth.php';
include 'db.php';

/* SEPETTEKİ ÜRÜNLER */
$toplam = 0;
$urunler = [];

$sorgu = mysqli_query($conn,
    "SELECT urunler.urun_adi, urunler.fiyat, sepet.miktar
     FROM sepet
     INNER JOIN urunler ON sepet.urun_id = urunler.id
     WHERE sepet.kullanici_id = $kullanici_id"
);

while ($row = mysqli_fetch_assoc($sorgu)) {
    $row['toplam'] = $row['fiyat'] * $row['miktar'];
    $toplam += $row['toplam'];
    $urunler[] = $row;
}

/* SİPARİŞ TAMAMLAMA */
if (isset($_POST['siparisi_tamamla'])) {

    if (!isset($_POST['adres'])) {
        header("Location: odeme.php");
        exit;
    }

    $adres = mysqli_real_escape_string($conn, $_POST['adres']);

    foreach ($urunler as $urun) {

        $urun_adi = mysqli_real_escape_string($conn, $urun['urun_adi']);
        $miktar = (int)$urun['miktar'];
        $fiyat = (int)$urun['fiyat'];
        $toplam_tutar = (int)$urun['toplam'];

        mysqli_query($conn,
            "INSERT INTO siparisler 
            (kullanici_id, urun_adi, miktar, fiyat, toplam, adres)
            VALUES
            ($kullanici_id, '$urun_adi', $miktar, $fiyat, $toplam_tutar, '$adres')"
        );
    }

    /* SEPETİ TEMİZLE */
    mysqli_query($conn,
        "DELETE FROM sepet WHERE kullanici_id = $kullanici_id"
    );

    header("Location: siparisler.php?success=1");
    exit;
}
?>


<html>
<head>
    <title>Ödeme Sayfası | Lucea</title>
</head>

<body style="margin:0; background-color:#F0EDED; font-family:serif; color:#552F2F;">


    <div style="text-align:center; padding:15px 0; border-bottom:2px solid #35181A;">
        <span style="font-size:28px; font-weight:bold; margin-right:50px;">LUCEA</span>
        <a href="index.php" style="margin:0 20px; text-decoration:none; color:#552F2F;">ANASAYFA</a> |
        <a href="favoriler.php" style="margin:0 20px; text-decoration:none; color:#552F2F;">FAVORİLER</a> |
        <a href="sepet.php" style="margin:0 20px; text-decoration:none; color:#552F2F;">SEPET</a> |
        <a href="iletisim.php" style="margin:0 20px; text-decoration:none; color:#552F2F;">İLETİŞİM</a>
    </div>

    <h2 style="text-align:center; color:#552F2F; margin-top:30px;">ÖDEME SAYFASI</h2>

    <form method="POST" style="width:80%; max-width:800px; margin:40px auto;">
        <h3 style="color:#552F2F;">ADRES BİLGİLERİ</h3>
        <textarea name="adres" rows="4" required
            style="width:100%; border:2px solid #35181A; padding:10px; background-color:#F0EDED; color:#552F2F;"></textarea>

        <h3 style="margin-top:30px; color:#552F2F;">KART BİLGİLERİ</h3>
        <label style="display:block; font-weight:bold;">KART NO</label>
        <input type="text" name="kart_no" maxlength="16" required 
            style="width:300px; border:1px solid #35181A; padding:5px; margin-bottom:10px;">
        <label style="display:block; font-weight:bold;">SKT</label>
        <input type="text" name="skt" placeholder="AA/YY" required 
            style="width:150px; border:1px solid #35181A; padding:5px; margin-bottom:10px;">
        <label style="display:block; font-weight:bold;">CVC</label>
        <input type="text" name="cvc" maxlength="3" required 
            style="width:150px; border:1px solid #35181A; padding:5px; margin-bottom:30px;">

        <div style="text-align:right;">
            <button type="submit" name="siparisi_tamamla"
                style="background-color:white; color:#552F2F; border:2px solid #35181A;
                       padding:10px 25px; font-weight:bold; cursor:pointer; border-radius:4px;">
                SİPARİŞİ TAMAMLA
            </button>
        </div>
    </form>

    <h3 style="text-align:center; color:#35181A;">Toplam Tutar: <?php echo $toplam; ?> TL</h3>

</body>
</html>
