<?php
session_start();
include "db.php";

if (!isset($_SESSION["kullanici_id"])) {
    header("Location: login.php");
    exit;
}

$kullanici_id = $_SESSION["kullanici_id"];

if (!isset($_POST["urun_id"])) {
    header("Location: favoriler.php");
    exit;
}

$urun_id = (int)$_POST["urun_id"];

mysqli_query(
    $conn,
    "DELETE FROM favoriler
     WHERE urun_id=$urun_id AND kullanici_id=$kullanici_id"
);

header("Location: favoriler.php");
exit;
?>
