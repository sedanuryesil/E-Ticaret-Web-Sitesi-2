<?php
session_start();
include "db.php";

if (!isset($_SESSION["kullanici_id"])) {
    header("Location: login.php");
    exit;
}

$kullanici_id = $_SESSION["kullanici_id"];

if (!isset($_POST["urun_id"])) {
    header("Location: index.php");
    exit;
}

$urun_id = (int)$_POST["urun_id"];

$sorgu = mysqli_query(
    $conn,
    "SELECT id FROM favoriler
     WHERE kullanici_id=$kullanici_id AND urun_id=$urun_id"
);

$var_mi = false;
while (mysqli_fetch_assoc($sorgu)) {
    $var_mi = true;
}

if (!$var_mi) {
    mysqli_query(
        $conn,
        "INSERT INTO favoriler (kullanici_id, urun_id)
         VALUES ($kullanici_id, $urun_id)"
    );
}

header("Location: urun_detay.php?id=$urun_id");
exit;
?>
