<?php
session_start();
include "db.php";

if (isset($_POST["giris"])) {

    $email = $_POST["email"];
    $sifre = $_POST["sifre"];

    $sorgu = mysqli_query(
        $conn,
        "SELECT id, ad, sifre FROM kullanicilar WHERE email='$email'"
    );

    $kullanici = mysqli_fetch_assoc($sorgu);

    if ($kullanici) {

        if ($sifre == $kullanici["sifre"] || password_verify($sifre, $kullanici["sifre"])) {

            $_SESSION["kullanici_id"] = $kullanici["id"];
            $_SESSION["ad"] = $kullanici["ad"];

            echo "Giriş başarılı. <a href='index.php'>Ana sayfa</a>";

        } else {
            echo "Şifre yanlış.";
        }

    } else {
        echo "Kullanıcı bulunamadı.";
    }
}
?>

<form method="post">
    <h2>Giriş Yap</h2>
    E-posta: <input type="email" name="email" required><br><br>
    Şifre: <input type="password" name="sifre" required><br><br>
    <button type="submit" name="giris">Giriş Yap</button>
</form>
