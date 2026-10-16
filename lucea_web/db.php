<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "lucea_web";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Bağlantı hatası");
}
?>
