<?php

session_start();
require 'auth.php';

wajibRole(['editor']);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Editor</title>
</head>
<body>

    <h2>HALAMAN EDITOR</h2>

    <p>Selamat datang, Editor!</p>

    <p>Anda memiliki hak akses sebagai Editor.</p>

    <a href="beranda.php">Kembali ke Beranda</a>

    <br><br>

    <a href="logout.php">Logout</a>

</body>
</html>