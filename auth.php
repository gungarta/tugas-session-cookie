<?php

function wajibLogin() {

    if (empty($_SESSION['login'])) {
        header("Location: login.php");
        exit();
    }

}

function wajibRole(array $boleh) {

    wajibLogin();

    if (!in_array($_SESSION['role'], $boleh, true)) {

        http_response_code(403);

        echo "<h2>403 - Akses Ditolak!</h2>";
        echo "<p>Anda tidak memiliki hak akses ke halaman ini.</p>";
        echo '<a href="beranda.php">Kembali ke Beranda</a>';

        exit();
    }

}

?>