<?php

session_start();
require 'auth.php';

wajibRole(['admin']);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Admin</title>
</head>
<body>

    <h2>HALAMAN ADMIN</h2>

    <p>Selamat datang, Administrator!</p>

    <p>Anda memiliki hak akses sebagai Admin.</p>

    <a href="beranda.php">Kembali ke Beranda</a>

    <br><br>

    <a href="logout.php">Logout</a>

</body>
</html>