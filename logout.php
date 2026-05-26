<?php
session_start();
session_unset();
session_destroy();
header("Location: index.php"); // Atau ganti ke 'login.php' sesuai nama halaman login Anda
exit();
?>