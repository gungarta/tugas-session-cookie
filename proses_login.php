<?php

session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['flash'] = "Username dan password wajib diisi!";
    header("Location: login.php");
    exit();
}

$stmt = $pdo->prepare(
    "SELECT * FROM users WHERE username = ?"
);

$stmt->execute([$username]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {

    session_regenerate_id(true);

    $_SESSION['login'] = true;
    $_SESSION['user'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    header("Location: beranda.php");
    exit();

} else {

    $_SESSION['flash'] = "Username atau password salah!";

    header("Location: login.php");
    exit();
}

?>