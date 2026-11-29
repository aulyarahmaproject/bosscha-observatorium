
<?php
require_once 'koneksi.php';

$sql = "SELECT nomor_inventaris, judul_koleksi, kategori
        FROM tabel_koleksi
        ORDER BY id_koleksi DESC";

$query = mysqli_query($conn, $sql);

if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Uji Katalog Dinamis</title>
</head>
<body>

<h1>Pengujian Katalog Dinamis</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>Nomor Inventaris</th>
        <th>Judul Koleksi</th>
        <th>Kategori</th>
    </tr>

    <?php while ($data = mysqli_fetch_assoc($query)) { ?>
    <tr>
        <td><?php echo htmlspecialchars($data['nomor_inventaris']); ?></td>
        <td><?php echo htmlspecialchars($data['judul_koleksi']); ?></td>
        <td><?php echo htmlspecialchars($data['kategori']); ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
