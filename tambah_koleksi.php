
<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

require_once 'koneksi.php';

$pesan = "";
$status = "";

if (isset($_POST['simpan'])) {

    $nomor = mysqli_real_escape_string($conn, $_POST['nomor_inventaris']);
    $judul = mysqli_real_escape_string($conn, $_POST['judul_koleksi']);
    $tahun = (int) $_POST['tahun_pemasangan'];
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);

    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $spesifikasi = mysqli_real_escape_string($conn, $_POST['spesifikasi']);
    $link_video = mysqli_real_escape_string($conn, $_POST['link_video']);

    // Folder penyimpanan
    $folder_foto = "Image/koleksi/";
    $folder_pdf = "dokumen/";

    if (!is_dir($folder_foto)) {
        mkdir($folder_foto, 0777, true);
    }

    if (!is_dir($folder_pdf)) {
        mkdir($folder_pdf, 0777, true);
    }

    $foto_tersimpan = [];
    $foto = "";
    $pdf = "";

    $upload_berhasil = true;

    // Upload maksimal 3 foto
    if (isset($_FILES['foto_koleksi'])) {

        $ekstensi_diizinkan = ['jpg', 'jpeg', 'png', 'webp'];

        for ($i = 0; $i < 3; $i++) {

            if (
                !empty($_FILES['foto_koleksi']['name'][$i]) &&
                $_FILES['foto_koleksi']['error'][$i] == 0
            ) {

                $nama_foto = $_FILES['foto_koleksi']['name'][$i];
                $tmp_foto = $_FILES['foto_koleksi']['tmp_name'][$i];

                $ekstensi_foto = strtolower(
                    pathinfo($nama_foto, PATHINFO_EXTENSION)
                );

                if (!in_array($ekstensi_foto, $ekstensi_diizinkan)) {

                    $upload_berhasil = false;
                    $pesan = "Format foto harus JPG, JPEG, PNG, atau WEBP.";
                    break;

                } else {

                    $nama_file_foto = uniqid('foto_') . '.' . $ekstensi_foto;
                    $tujuan_foto = $folder_foto . $nama_file_foto;

                    if (move_uploaded_file($tmp_foto, $tujuan_foto)) {

                        $foto_tersimpan[] = $tujuan_foto;

                    } else {

                        $upload_berhasil = false;
                        $pesan = "Foto gagal diunggah.";
                        break;
                    }
                }

            } elseif (
                isset($_FILES['foto_koleksi']['error'][$i]) &&
                $_FILES['foto_koleksi']['error'][$i] != 0 &&
                $_FILES['foto_koleksi']['error'][$i] != 4
            ) {

                $upload_berhasil = false;
                $pesan = "Terjadi kesalahan saat mengunggah foto.";
                break;
            }
        }
    }

    // Foto pertama menjadi foto utama
    if (!empty($foto_tersimpan)) {
        $foto = $foto_tersimpan[0];
    }

    // Upload PDF
    if ($upload_berhasil && !empty($_FILES['file_pdf']['name'])) {

        $nama_pdf = $_FILES['file_pdf']['name'];
        $tmp_pdf = $_FILES['file_pdf']['tmp_name'];
        $ekstensi_pdf = strtolower(pathinfo($nama_pdf, PATHINFO_EXTENSION));

        if (
            $ekstensi_pdf == 'pdf' &&
            $_FILES['file_pdf']['error'] == 0
        ) {

            $nama_file_pdf = uniqid('dokumen_') . '.pdf';
            $tujuan_pdf = $folder_pdf . $nama_file_pdf;

            if (move_uploaded_file($tmp_pdf, $tujuan_pdf)) {
                $pdf = $tujuan_pdf;
            } else {
                $upload_berhasil = false;
                $pesan = "File PDF gagal diunggah.";
            }

        } else {

            $upload_berhasil = false;
            $pesan = "File dokumen harus berformat PDF.";
        }
    }

    if ($upload_berhasil) {

        $cek = mysqli_query($conn, "
            SELECT id_kategori
            FROM kategori
            WHERE nama_kategori = '$kategori'
        ");

        if ($cek && mysqli_num_rows($cek) > 0) {

            $data_kategori = mysqli_fetch_assoc($cek);
            $id_kategori = $data_kategori['id_kategori'];

            $query = mysqli_query($conn, "
                INSERT INTO tabel_koleksi
                (
                    nomor_inventaris,
                    judul_koleksi,
                    tahun_pemasangan,
                    kategori,
                    id_kategori_fk,
                    deskripsi,
                    spesifikasi,
                    link_video,
                    foto_koleksi,
                    file_pdf,
                    tanggal_input
                )
                VALUES
                (
                    '$nomor',
                    '$judul',
                    '$tahun',
                    '$kategori',
                    '$id_kategori',
                    '$deskripsi',
                    '$spesifikasi',
                    '$link_video',
                    '$foto',
                    '$pdf',
                    NOW()
                )
            ");

            if ($query) {

                // Mengambil ID koleksi yang baru ditambahkan
                $id_koleksi_baru = mysqli_insert_id($conn);

                // Menyimpan semua foto ke tabel koleksi_foto
                foreach ($foto_tersimpan as $nama_file) {

                    $nama_file_db = mysqli_real_escape_string(
                        $conn,
                        $nama_file
                    );

                    mysqli_query($conn, "
                        INSERT INTO koleksi_foto
                        (id_koleksi_fk, nama_file)
                        VALUES
                        ('$id_koleksi_baru', '$nama_file_db')
                    ");
                }

                $pesan = "Koleksi berhasil ditambahkan!";
                $status = "success";

            } else {

                $pesan = "Gagal menambahkan koleksi: " . mysqli_error($conn);
                $status = "error";
            }

        } else {

            $pesan = "Kategori tidak ditemukan.";
            $status = "error";
        }
    } else {

        $status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Koleksi - Admin Bosscha</title>
    <link rel="stylesheet" href="css/admin.css">
</head>

<body class="form-admin-page">

<header class="admin-header">
    <div class="admin-brand">
        <img src="Image/logo.svg" alt="Logo Observatorium Bosscha" class="admin-logo">
        <span>Panel Administrasi</span>
    </div>

    <a href="logout.php" class="logout">Logout</a>
</header>

<main class="form-admin-container">

    <a href="kelola_koleksi.php" class="form-back-link">
        ← Kembali ke Kelola Koleksi
    </a>

    <section class="form-admin-heading">
        <p>ADMINISTRATOR</p>
        <h1>Tambah Koleksi</h1>
        <span>Masukkan informasi koleksi baru ke dalam database GLAM Bosscha.</span>
    </section>

    <?php if ($pesan != "") { ?>
        <div class="form-notice <?php echo $status; ?>">
            <?php echo htmlspecialchars($pesan); ?>
        </div>
    <?php } ?>

    <section class="form-card">

        <div class="form-card-heading">
            <h2>Informasi Koleksi</h2>
            <p>Lengkapi data berikut sesuai informasi koleksi.</p>
        </div>

        <form method="POST" enctype="multipart/form-data" class="collection-form">

            <div class="form-group">
                <label>Nomor Inventaris</label>
                <input type="text" name="nomor_inventaris"
                    placeholder="Contoh: BOS-INS-007" required>
            </div>

            <div class="form-group">
                <label>Nama Koleksi</label>
                <input type="text" name="judul_koleksi"
                    placeholder="Masukkan nama koleksi" required>
            </div>

            <div class="form-group">
                <label>Tahun Pemasangan</label>
                <input type="number" name="tahun_pemasangan"
                    placeholder="Contoh: 2024" min="1000" max="9999" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Instrumen Astronomi">Instrumen Astronomi</option>
                </select>
            </div>

            <div class="form-group">
                <label>Deskripsi Koleksi</label>
                <textarea name="deskripsi" rows="4"
                    placeholder="Tuliskan deskripsi koleksi..."></textarea>
            </div>

            <div class="form-group">
                <label>Spesifikasi Koleksi</label>
                <textarea name="spesifikasi" rows="4"
                    placeholder="Contoh: Diameter lensa: 60 cm&#10;Panjang fokus: 1080 cm"></textarea>
            </div>

            <div class="form-group">
                <label>Link Video YouTube</label>
                <input type="url" name="link_video"
                    placeholder="https://www.youtube.com/watch?v=...">
            </div>

            <div class="form-group">
                <label>Foto Koleksi 1 (Foto Utama)</label>
                <input type="file" name="foto_koleksi[]"
                    accept=".jpg,.jpeg,.png,.webp">
                <small>Foto pertama akan digunakan sebagai foto utama katalog.</small>
            </div>

            <div class="form-group">
                <label>Foto Koleksi 2</label>
                <input type="file" name="foto_koleksi[]"
                    accept=".jpg,.jpeg,.png,.webp">
            </div>

            <div class="form-group">
                <label>Foto Koleksi 3</label>
                <input type="file" name="foto_koleksi[]"
                    accept=".jpg,.jpeg,.png,.webp">
            </div>

            <div class="form-group">
                <label>Dokumen PDF</label>
                <input type="file" name="file_pdf" accept=".pdf">
                <small>Unggah dokumen informasi koleksi dalam format PDF.</small>
            </div>

            <div class="form-actions">
                <a href="kelola_koleksi.php" class="cancel-button">Batal</a>
                <button type="submit" name="simpan">Simpan Koleksi</button>
            </div>

        </form>
    </section>

</main>

<?php include 'footer.php'; ?>

</body>
</html>
