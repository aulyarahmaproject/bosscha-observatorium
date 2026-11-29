<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

require_once 'koneksi.php';

if (!isset($_GET['id']) && !isset($_POST['id'])) {
    header("Location: kelola_koleksi.php");
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : (int) $_GET['id'];

if (isset($_POST['konfirmasi'])) {
    $query = mysqli_query($conn, "DELETE FROM tabel_koleksi WHERE id_koleksi = $id");

    if ($query) {
        header("Location: kelola_koleksi.php");
        exit;
    } else {
        echo "Gagal menghapus koleksi: " . mysqli_error($conn);
        exit;
    }
}

$query = mysqli_query($conn, "SELECT judul_koleksi FROM tabel_koleksi WHERE id_koleksi = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data koleksi tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Hapus Koleksi</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

<h1>Konfirmasi Hapus Koleksi</h1>

<p>Apakah kamu yakin ingin menghapus koleksi ini?</p>

<p><strong><?php echo htmlspecialchars($data['judul_koleksi']); ?></strong></p>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <button type="submit" name="konfirmasi">Ya, Hapus</button>
</form>

<br>

<a href="kelola_koleksi.php">Batal</a>

</body>
</html>