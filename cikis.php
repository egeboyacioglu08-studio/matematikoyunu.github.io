<?php
session_start();
session_unset(); // Değişkenleri temizle
session_destroy(); // Oturumu yok et
header("Location: giris.php"); // Giriş sayfasına yönlendir
exit;
?>