
<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

require_once 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM tabel_koleksi ORDER BY id_koleksi ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Koleksi - Admin Bosscha</title>
    <link rel="stylesheet" href="css/admin.css">
</head>

<body class="kelola-page">

<header class="admin-header">
    <div class="admin-brand">
        <img src="Image/logo.svg" alt="Logo Observatorium Bosscha" class="admin-logo">
        <span>Panel Administrasi</span>
    </div>

    <a href="logout.php" class="logout">Logout</a>
</header>

<main class="kelola-container">

    <div class="kelola-top">
        <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>

        <div class="kelola-heading">
            <div>
                <p class="kelola-label">ADMINISTRATOR</p>
                <h1>Kelola Koleksi</h1>
                <p class="kelola-description">
                    Lihat dan atur data koleksi digital Observatorium Bosscha.
                </p>
            </div>

            <a href="tambah_koleksi.php" class="add-button">
                + Tambah Koleksi
            </a>
        </div>
    </div>

    <section class="table-container">

        <div class="table-heading">
            <div>
                <h2>Daftar Koleksi</h2>
                <p>Data koleksi yang tersimpan dalam database.</p>
            </div>
        </div>

        <div class="table-scroll">
            <table class="collection-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nomor Inventaris</th>
                        <th>Nama Koleksi</th>
                        <th>Tahun Pemasangan</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><?php echo $data['id_koleksi']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($data['nomor_inventaris']); ?>
                        </td>

                        <td class="collection-name">
                            <?php echo htmlspecialchars($data['judul_koleksi']); ?>
                        </td>

                        <td><?php echo htmlspecialchars($data['tahun_pemasangan']); ?></td>

                        <td>
                            <span class="category-label">
                                <?php echo htmlspecialchars($data['kategori']); ?>
                            </span>
                        </td>

                        <td class="action-cell">
                            <a class="edit-button"
                               href="edit_koleksi.php?id=<?php echo $data['id_koleksi']; ?>">
                                Edit
                            </a>

                            <a class="delete-button"
                               href="hapus_koleksi.php?id=<?php echo $data['id_koleksi']; ?>">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    <?php } ?>

                    <?php if (mysqli_num_rows($query) === 0) { ?>
                    <tr>
                        <td colspan="6" class="empty-data">
                            Belum ada data koleksi.
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </section>

</main>

<?php include 'footer.php'; ?>

</body>
</html>
