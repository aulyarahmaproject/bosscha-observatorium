<?php
session_start();

$pesan_login = "";

if (isset($_SESSION['pesan_login'])) {
    $pesan_login = $_SESSION['pesan_login'];
    unset($_SESSION['pesan_login']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin Bosscha</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="login-page">

    <div class="login-container">

        <div class="login-header">
            <img src="Image/logo.svg"
                 alt="Logo Observatorium Bosscha"
                 class="login-logo">

            <h2>Login Admin</h2>
            <p>Observatorium Bosscha</p>
        </div>

<?php if (!empty($pesan_login)) : ?>
    <div class="pesan-error">
        <?= htmlspecialchars($pesan_login); ?>
    </div>
<?php endif; ?>

        <form action="proses_login.php" method="POST">

            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>

            <button type="submit">Login</button>

        </form>

    </div>

</body>
</html>
