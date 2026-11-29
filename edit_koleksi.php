
<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

require_once 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: kelola_koleksi.php");
    exit;
}

$id = (int) $_GET['id'];

$folder_foto = 'Image/koleksi/';
$folder_pdf = 'dokumen/';

if (!is_dir($folder_foto)) {
    mkdir($folder_foto, 0777, true);
}

if (!is_dir($folder_pdf)) {
    mkdir($folder_pdf, 0777, true);
}

// Mengambil data koleksi
$query = mysqli_query($conn, "
    SELECT * FROM tabel_koleksi
    WHERE id_koleksi = $id
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data koleksi tidak ditemukan.");
}

$pesan = "";
$status = "";

// Memindahkan foto lama ke tabel koleksi_foto jika belum ada
$cek_foto = mysqli_query($conn, "
    SELECT COUNT(*) AS jumlah
    FROM koleksi_foto
    WHERE id_koleksi_fk = $id
");

$jumlah_foto = mysqli_fetch_assoc($cek_foto)['jumlah'];

if ($jumlah_foto == 0 && !empty($data['foto_koleksi'])) {
    $foto_lama = mysqli_real_escape_string(
        $conn,
        $data['foto_koleksi']
    );

    mysqli_query($conn, "
        INSERT INTO koleksi_foto (id_koleksi_fk, nama_file)
        VALUES ($id, '$foto_lama')
    ");
}

// Menghapus foto dengan tombol X
if (isset($_POST['hapus_foto_id'])) {

    $id_foto = (int) $_POST['hapus_foto_id'];

    $ambil_foto = mysqli_query($conn, "
        SELECT nama_file
        FROM koleksi_foto
        WHERE id_foto = $id_foto
        AND id_koleksi_fk = $id
    ");

    $foto_hapus = mysqli_fetch_assoc($ambil_foto);

    if ($foto_hapus) {

        $nama_file = $foto_hapus['nama_file'];

        $hapus = mysqli_query($conn, "
            DELETE FROM koleksi_foto
            WHERE id_foto = $id_foto
            AND id_koleksi_fk = $id
        ");

        if ($hapus) {

            if (
                !preg_match('/^https?:\/\//i', $nama_file)
                && is_file($nama_file)
            ) {
                unlink($nama_file);
            }

            // Memperbarui foto utama
            $foto_utama = mysqli_query($conn, "
                SELECT nama_file
                FROM koleksi_foto
                WHERE id_koleksi_fk = $id
                ORDER BY id_foto ASC
                LIMIT 1
            ");

            $utama = mysqli_fetch_assoc($foto_utama);
            $nama_utama = $utama ? $utama['nama_file'] : '';

            $nama_utama_db = mysqli_real_escape_string(
                $conn,
                $nama_utama
            );

            mysqli_query($conn, "
                UPDATE tabel_koleksi
                SET foto_koleksi = '$nama_utama_db'
                WHERE id_koleksi = $id
            ");
        }
    }

    header("Location: edit_koleksi.php?id=$id");
    exit;
}

// Menyimpan perubahan
if (isset($_POST['simpan'])) {

    $nomor = mysqli_real_escape_string(
        $conn,
        $_POST['nomor_inventaris']
    );

    $judul = mysqli_real_escape_string(
        $conn,
        $_POST['judul_koleksi']
    );

    $tahun = (int) $_POST['tahun_pemasangan'];

    $deskripsi = mysqli_real_escape_string(
        $conn,
        $_POST['deskripsi']
    );

    $spesifikasi = mysqli_real_escape_string(
        $conn,
        $_POST['spesifikasi']
    );

    $link_video = mysqli_real_escape_string(
        $conn,
        $_POST['link_video']
    );

    // Menyiapkan PDF
    $pdf = $data['file_pdf'] ?? '';
    $pdf_lama = $pdf;
    $hapus_pdf = false;

    if (isset($_POST['hapus_pdf'])) {
        $pdf = '';
        $hapus_pdf = true;
    }

    // Upload PDF baru
    if (
        isset($_FILES['file_pdf']) &&
        $_FILES['file_pdf']['error'] != UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['file_pdf']['error'] == UPLOAD_ERR_OK) {

            $ekstensi = strtolower(pathinfo(
                $_FILES['file_pdf']['name'],
                PATHINFO_EXTENSION
            ));

            if ($ekstensi == 'pdf') {

                $nama_pdf = uniqid('dokumen_') . '.pdf';
                $tujuan_pdf = $folder_pdf . $nama_pdf;

                if (move_uploaded_file(
                    $_FILES['file_pdf']['tmp_name'],
                    $tujuan_pdf
                )) {
                    $pdf = $tujuan_pdf;
                    $hapus_pdf = true;
                } else {
                    $pesan = "Gagal mengunggah PDF.";
                    $status = "error";
                }

            } else {
                $pesan = "File yang diunggah harus berformat PDF.";
                $status = "error";
            }

        } else {
            $pesan = "Terjadi kesalahan saat mengunggah PDF.";
            $status = "error";
        }
    }

    // Upload maksimal 3 foto dari 3 input terpisah
    if ($pesan == "" && isset($_FILES['foto_koleksi'])) {

        $jumlah_upload = count($_FILES['foto_koleksi']['name']);

        for ($i = 0; $i < $jumlah_upload; $i++) {

            if (
                $_FILES['foto_koleksi']['error'][$i]
                == UPLOAD_ERR_NO_FILE
            ) {
                continue;
            }

            if (
                $_FILES['foto_koleksi']['error'][$i]
                != UPLOAD_ERR_OK
            ) {
                $pesan = "Terjadi kesalahan saat mengunggah foto.";
                $status = "error";
                break;
            }

            $ekstensi = strtolower(pathinfo(
                $_FILES['foto_koleksi']['name'][$i],
                PATHINFO_EXTENSION
            ));

            $ekstensi_diizinkan = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($ekstensi, $ekstensi_diizinkan)) {
                $pesan = "Format foto harus JPG, JPEG, PNG, atau WEBP.";
                $status = "error";
                break;
            }

            $nama_foto = uniqid('foto_') . '.' . $ekstensi;
            $tujuan_foto = $folder_foto . $nama_foto;

            if (move_uploaded_file(
                $_FILES['foto_koleksi']['tmp_name'][$i],
                $tujuan_foto
            )) {

                $foto_db = mysqli_real_escape_string(
                    $conn,
                    $tujuan_foto
                );

                $simpan_foto = mysqli_query($conn, "
                    INSERT INTO koleksi_foto
                    (id_koleksi_fk, nama_file)
                    VALUES ($id, '$foto_db')
                ");

                if (!$simpan_foto) {
                    if (is_file($tujuan_foto)) {
                        unlink($tujuan_foto);
                    }

                    $pesan = "Gagal menyimpan foto ke database.";
                    $status = "error";
                    break;
                }

            } else {
                $pesan = "Gagal mengunggah foto.";
                $status = "error";
                break;
            }
        }
    }

    // Memperbarui data koleksi
    if ($pesan == "") {

        $query_utama = mysqli_query($conn, "
            SELECT nama_file
            FROM koleksi_foto
            WHERE id_koleksi_fk = $id
            ORDER BY id_foto ASC
            LIMIT 1
        ");

        $foto_utama = mysqli_fetch_assoc($query_utama);
        $foto = $foto_utama ? $foto_utama['nama_file'] : '';

        $foto_db = mysqli_real_escape_string($conn, $foto);
        $pdf_db = mysqli_real_escape_string($conn, $pdf);

        $query_update = mysqli_query($conn, "
            UPDATE tabel_koleksi SET
                nomor_inventaris = '$nomor',
                judul_koleksi = '$judul',
                tahun_pemasangan = '$tahun',
                deskripsi = '$deskripsi',
                spesifikasi = '$spesifikasi',
                link_video = '$link_video',
                foto_koleksi = '$foto_db',
                file_pdf = '$pdf_db'
            WHERE id_koleksi = $id
        ");

        if ($query_update) {

            // Menghapus PDF lama jika diganti atau dihapus
            if (
                $hapus_pdf &&
                !empty($pdf_lama) &&
                $pdf_lama != $pdf &&
                !preg_match('/^https?:\/\//i', $pdf_lama) &&
                is_file($pdf_lama)
            ) {
                unlink($pdf_lama);
            }

            header("Location: kelola_koleksi.php");
            exit;

        } else {
            $pesan = "Gagal mengubah data: " . mysqli_error($conn);
            $status = "error";
        }
    }
}

// Mengambil seluruh foto
$query_foto = mysqli_query($conn, "
    SELECT * FROM koleksi_foto
    WHERE id_koleksi_fk = $id
    ORDER BY id_foto ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Koleksi - Admin Bosscha</title>
    <link rel="stylesheet" href="css/admin.css">

    <style>
        .gallery-edit {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin: 12px 0 20px;
        }

        .photo-edit-item {
            position: relative;
            width: 125px;
            height: 110px;
        }

        .photo-edit-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ded9eb;
        }

        .delete-photo {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 25px;
            height: 25px;
            border: none;
            border-radius: 50%;
            background: #d9534f;
            color: white;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
        }

        .delete-photo:hover {
            background: #b52b27;
        }

        .photo-input {
            margin-bottom: 15px;
        }

        .photo-input label {
            display: block;
            margin-bottom: 7px;
        }
    </style>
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
        <h1>Edit Koleksi</h1>
        <span>Perbarui informasi koleksi digital Observatorium Bosscha.</span>
    </section>

    <?php if ($pesan != "") { ?>
        <div class="form-notice <?php echo $status; ?>">
            <?php echo htmlspecialchars($pesan); ?>
        </div>
    <?php } ?>

    <section class="form-card">

        <div class="form-card-heading">
            <h2>Informasi Koleksi</h2>
            <p>Ubah informasi pada kolom yang tersedia.</p>
        </div>

        <form method="POST" enctype="multipart/form-data" class="collection-form">

            <div class="form-group">
                <label>Nomor Inventaris</label>
                <input type="text" name="nomor_inventaris"
                    value="<?php echo htmlspecialchars($data['nomor_inventaris']); ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Nama Koleksi</label>
                <input type="text" name="judul_koleksi"
                    value="<?php echo htmlspecialchars($data['judul_koleksi']); ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Tahun Pemasangan</label>
                <input type="number" name="tahun_pemasangan"
                    value="<?php echo htmlspecialchars($data['tahun_pemasangan']); ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Deskripsi Koleksi</label>
                <textarea name="deskripsi" rows="5"><?php
                    echo htmlspecialchars($data['deskripsi'] ?? '');
                ?></textarea>
            </div>

            <div class="form-group">
                <label>Spesifikasi Koleksi</label>
                <textarea name="spesifikasi" rows="5"
                    placeholder="Contoh:
Jenis: Teleskop Schmidt
Fungsi: Pengamatan astronomi"><?php
                    echo htmlspecialchars($data['spesifikasi'] ?? '');
                ?></textarea>
                <small>Gunakan format Nama Spesifikasi: Isi Spesifikasi, satu baris untuk setiap spesifikasi.</small>
            </div>

            <div class="form-group">
                <label>Link Video YouTube</label>
                <input type="url" name="link_video"
                    value="<?php echo htmlspecialchars($data['link_video'] ?? ''); ?>"
                    placeholder="https://www.youtube.com/watch?v=...">
            </div>

            <div class="form-group">
                <label>Foto Koleksi</label>
                <small>Foto yang sudah tersimpan:</small>

                <div class="gallery-edit">

                    <?php while ($foto = mysqli_fetch_assoc($query_foto)) { ?>

                        <div class="photo-edit-item">

                            <img
                                src="<?php echo htmlspecialchars($foto['nama_file']); ?>"
                                alt="Foto koleksi">

                            <button
                                type="submit"
                                name="hapus_foto_id"
                                value="<?php echo $foto['id_foto']; ?>"
                                class="delete-photo"
                                title="Hapus foto"
                                onclick="return confirm('Yakin ingin menghapus foto ini?')">
                                ×
                            </button>

                        </div>

                    <?php } ?>

                </div>

                <div class="photo-input">
                    <label>Foto 1</label>
                    <input type="file" name="foto_koleksi[]"
                        accept=".jpg,.jpeg,.png,.webp">
                </div>

                <div class="photo-input">
                    <label>Foto 2</label>
                    <input type="file" name="foto_koleksi[]"
                        accept=".jpg,.jpeg,.png,.webp">
                </div>

                <div class="photo-input">
                    <label>Foto 3</label>
                    <input type="file" name="foto_koleksi[]"
                        accept=".jpg,.jpeg,.png,.webp">
                </div>

                <small>
                    Kamu bisa memilih foto secara terpisah.
                    Format JPG, JPEG, PNG, atau WEBP.
                </small>
            </div>

            <div class="form-group">
                <label>File PDF Koleksi</label>

                <?php if (!empty($data['file_pdf'])) { ?>
                    <p>
                        PDF saat ini:
                        <a href="<?php echo htmlspecialchars($data['file_pdf']); ?>"
                           target="_blank">
                            Lihat dokumen
                        </a>
                    </p>

                    <label>
                        <input type="checkbox" name="hapus_pdf" value="1">
                        Hapus PDF saat ini
                    </label>
                <?php } ?>

                <input type="file" name="file_pdf" accept=".pdf">
                <small>Kosongkan jika tidak ingin mengganti PDF.</small>
            </div>

            <div class="form-actions">
                <a href="kelola_koleksi.php" class="cancel-button">Batal</a>
                <button type="submit" name="simpan">Simpan Perubahan</button>
            </div>

        </form>
    </section>

</main>

<?php include 'footer.php'; ?>

</body>
</html>
