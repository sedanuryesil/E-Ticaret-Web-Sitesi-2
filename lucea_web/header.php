<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<div style="text-align:center; padding:15px 0; border-bottom:2px solid #35181A; background-color:#F0EDED;">
    <span style="font-size:28px; font-weight:bold; margin-right:50px; color:#552F2F;">LUCEA</span>

    <a href="index.php" style="margin:0 15px; text-decoration:none; color:#552F2F;">ANASAYFA</a> |
    <a href="favoriler.php" style="margin:0 15px; text-decoration:none; color:#552F2F;">FAVORİLER</a> |
    <a href="sepet.php" style="margin:0 15px; text-decoration:none; color:#552F2F;">SEPET</a> |
    <a href="iletisim.php" style="margin:0 15px; text-decoration:none; color:#552F2F;">İLETİŞİM</a> |

    <?php if (isset($_SESSION["kullanici_id"])): ?>
        <a href="logout.php" style="margin:0 15px; text-decoration:none; color:#552F2F;">ÇIKIŞ</a>
    <?php else: ?>
        <a href="login.php" style="margin:0 15px; text-decoration:none; color:#552F2F;">GİRİŞ YAP</a> |
        <a href="register.php" style="margin:0 15px; text-decoration:none; color:#552F2F;">KAYIT OL</a>
    <?php endif; ?>
</div>
