<?php
session_start();
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT id_admin, username, password
              FROM admin
              WHERE username = ?";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_bind_result(
        $stmt,
        $id_admin,
        $username_db,
        $password_db
    );

    if (mysqli_stmt_fetch($stmt)) {

        if ($password === $password_db) {

            session_regenerate_id(true);

            $_SESSION['id_admin'] = $id_admin;
            $_SESSION['username'] = $username_db;

            mysqli_stmt_close($stmt);

            header("Location: dashboard.php");
            exit;

        } else {
            $_SESSION['pesan_login'] = "Password yang dimasukkan salah.";
        }

    } else {
        $_SESSION['pesan_login'] = "Username tidak terdaftar.";
    }

    mysqli_stmt_close($stmt);

    header("Location: login.php");
    exit;

} else {
    header("Location: login.php");
    exit;
}
?>