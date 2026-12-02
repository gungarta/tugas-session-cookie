<?php
session_start();

if (!empty($_SESSION['login'])) {
    header("Location: beranda.php");
    exit();
}

$error = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login RBAC</title>
</head>
<body>

    <h2>LOGIN SISTEM RBAC</h2>

    <?php if ($error): ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form action="proses_login.php" method="POST">

        <label>Username</label><br>
        <input type="text" name="username" required>

        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" required>

        <br><br>

        <button type="submit">Login</button>

    </form>

</body>
</html>