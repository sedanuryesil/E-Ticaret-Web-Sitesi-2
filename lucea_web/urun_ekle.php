<?php
include 'db.php';
session_start();
?>

<h2>Yeni Ürün Ekle</h2>

<form method="POST" enctype="multipart/form-data">
    Ürün Adı: <input type="text" name="urun_adi" required><br><br>
    Açıklama: <textarea name="aciklama" rows="4" cols="40"></textarea><br><br>
    Fiyat: <input type="number" step="0.01" name="fiyat" required><br><br>
    Stok: <input type="number" name="stok" required><br><br>

    Kategori:
    <select name="kategori_id" required>
        <option value="">-- Seç --</option>
        <?php
        $sql = "SELECT * FROM kategoriler";
        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='".$row['id']."'>".$row['kategori_adi']."</option>";
        }
        ?>
    </select><br><br>

    Resim Seç: <input type="file" name="resim" accept="image/*" required><br><br>

    <button type="submit" name="ekle">Ürün Ekle</button>
</form>

<?php
if (isset($_POST['ekle'])) {

    $urun_adi    = mysqli_real_escape_string($conn, $_POST['urun_adi']);
    $aciklama    = mysqli_real_escape_string($conn, $_POST['aciklama']);
    $fiyat       = $_POST['fiyat'];
    $stok        = $_POST['stok'];
    $kategori_id = $_POST['kategori_id'];

    $hedef_klasor = "resimler/";
    $dosya_adi = basename($_FILES["resim"]["name"]);
    $hedef_yol = $hedef_klasor . $dosya_adi;

    if (move_uploaded_file($_FILES["resim"]["tmp_name"], $hedef_yol)) {

        $sql = "INSERT INTO urunler 
                (urun_adi, aciklama, fiyat, stok, kategori_id, resim)
                VALUES 
                ('$urun_adi', '$aciklama', '$fiyat', '$stok', '$kategori_id', '$hedef_yol')";

        if (mysqli_query($conn, $sql)) {
            echo "<p>Ürün başarıyla eklendi ✅</p>";
        } else {
            echo "<p>Hata oluştu ❌</p>";
        }

    } else {
        echo "<p>Resim yüklenemedi ❌</p>";
    }
}
?>
