<?php

session_start();
require 'auth.php';

wajibRole(['admin', 'editor', 'viewer']);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Beranda</title>
</head>
<body>

    <h2>SELAMAT DATANG DI BERANDA</h2>

    <p>
        Username:
        <?php echo htmlspecialchars($_SESSION['user']); ?>
    </p>

    <p>
        Role:
        <?php echo htmlspecialchars($_SESSION['role']); ?>
    </p>

    <h3>Menu</h3>

    <?php if ($_SESSION['role'] === 'admin'): ?>
        <a href="admin.php">Halaman Admin</a>
    <?php elseif ($_SESSION['role'] === 'editor'): ?>
        <a href="editor.php">Halaman Editor</a>
    <?php else: ?>
        <p>Anda hanya memiliki akses ke halaman beranda.</p>
    <?php endif; ?>

    <br><br>

    <a href="logout.php">Logout</a>

</body>
</html>