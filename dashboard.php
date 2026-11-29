
<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

require_once 'koneksi.php';

$query_jumlah = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tabel_koleksi");
$data_jumlah = mysqli_fetch_assoc($query_jumlah);
$total_koleksi = $data_jumlah['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Bosscha</title>
    <link rel="stylesheet" href="css/admin.css">
</head>

<body class="dashboard-page">

<header class="admin-header">
    <div class="admin-brand">
        <img src="Image/logo.svg" alt="Logo Observatorium Bosscha" class="admin-logo">
        <span>Panel Administrasi</span>
    </div>

    <a href="logout.php" class="logout">Logout</a>
</header>

<main class="dashboard-container">

    <section class="dashboard-welcome">
        <p class="dashboard-label">ADMINISTRATOR</p>
        <h1>Dashboard Admin</h1>

        <p class="welcome-text">
            Selamat datang, 
            <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>.
            Kelola koleksi digital Observatorium Bosscha melalui halaman ini.
        </p>
    </section>

    <section class="dashboard-summary">
        <div class="summary-card">
            <div>
                <p>Total Data Koleksi</p>
                <h2><?php echo $total_koleksi; ?></h2>
                <span>Data tersimpan dalam database</span>
            </div>
            <div class="summary-icon">01</div>
        </div>
    </section>

    <section class="dashboard-section">
        <div class="section-heading">
            <div>
                <p>MENU UTAMA</p>
                <h2>Pengelolaan Koleksi</h2>
            </div>
            <span>Observatorium Bosscha</span>
        </div>

        <div class="admin-menu">

            <div class="admin-menu-item">
                <span class="menu-number">01</span>
                <h3>Kelola Koleksi</h3>
                <p>
                    Lihat seluruh data koleksi yang tersimpan.
                    Kamu juga dapat mengubah dan menghapus data.
                </p>
                <a href="kelola_koleksi.php">Kelola Data <span>→</span></a>
            </div>

            <div class="admin-menu-item">
                <span class="menu-number">02</span>
                <h3>Tambah Koleksi</h3>
                <p>
                    Masukkan informasi koleksi baru agar
                    tersimpan di dalam database GLAM Bosscha.
                </p>
                <a href="tambah_koleksi.php">Tambah Data <span>→</span></a>
            </div>

        </div>
    </section>

</main>

<?php include 'footer.php'; ?>

</body>
</html>
