<?php
include "db.php";

if (isset($_POST["kayit"])) {
    $ad = $_POST["ad"];
    $soyad = $_POST["soyad"];
    $email = $_POST["email"];
    $sifre = $_POST["sifre"];

    // Şifreyi düz kaydediyoruz (hocanın sevdiği en temel seviye)
    // Eğer hash isterse, bunu sonradan ekleriz
    $sql_kontrol = "SELECT * FROM kullanicilar WHERE email='$email'";
    $sorgu = mysqli_query($conn, $sql_kontrol);

    $kullanici = mysqli_fetch_assoc($sorgu);

    if ($kullanici) {
        echo "Bu e-posta zaten kayıtlı.";
    } else {
        $sql_ekle = "INSERT INTO kullanicilar (ad, soyad, email, sifre)
                     VALUES ('$ad', '$soyad', '$email', '$sifre')";

        if (mysqli_query($conn, $sql_ekle)) {
            echo "Kayıt başarılı. <a href='login.php'>Giriş yap</a>";
        } else {
            echo "Kayıt sırasında hata oluştu.";
        }
    }
}
?>

<form method="post">
    <h2>Üye Ol</h2>
    Ad: <input type="text" name="ad" required><br><br>
    Soyad: <input type="text" name="soyad" required><br><br>
    E-posta: <input type="email" name="email" required><br><br>
    Şifre: <input type="password" name="sifre" required><br><br>
    <button type="submit" name="kayit">Kayıt Ol</button>
</form>
