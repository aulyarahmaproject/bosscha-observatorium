
<?php
require_once 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: Instrumen_Dokumentasi_Astronomi.php");
    exit;
}

$id = (int) $_GET['id'];

// Mengambil data koleksi
$query = mysqli_query($conn, "
    SELECT * FROM tabel_koleksi
    WHERE id_koleksi = $id
");

if (!$query || mysqli_num_rows($query) == 0) {
    die("Koleksi tidak ditemukan.");
}

$data = mysqli_fetch_assoc($query);
$judul = $data['judul_koleksi'];

// Mengambil spesifikasi dari database
$spesifikasi = [];

if (!empty($data['spesifikasi'])) {
    $baris_spesifikasi = preg_split(
        '/\r\n|\r|\n/',
        $data['spesifikasi']
    );

    foreach ($baris_spesifikasi as $baris) {
        $bagian = explode(':', $baris, 2);

        if (count($bagian) == 2) {
            $spesifikasi[trim($bagian[0])] = trim($bagian[1]);
        }
    }
}

// Mengubah link YouTube menjadi link embed
$link_video = trim($data['link_video'] ?? '');

if (strpos($link_video, 'youtube.com/watch?v=') !== false) {
    $video_id = explode('&', explode('v=', $link_video)[1])[0];
    $link_video = 'https://www.youtube.com/embed/' . $video_id;

} elseif (strpos($link_video, 'youtu.be/') !== false) {
    $video_id = explode('?', explode('youtu.be/', $link_video)[1])[0];
    $link_video = 'https://www.youtube.com/embed/' . $video_id;
}

// Mengambil semua foto dari tabel koleksi_foto
$query_foto = mysqli_query($conn, "
    SELECT nama_file
    FROM koleksi_foto
    WHERE id_koleksi_fk = $id
    ORDER BY id_foto ASC
");

$foto = [];

if ($query_foto) {
    while ($row_foto = mysqli_fetch_assoc($query_foto)) {
        $foto[] = $row_foto['nama_file'];
    }
}

// Menggunakan foto lama jika galeri masih kosong
if (empty($foto) && !empty($data['foto_koleksi'])) {
    $foto[] = $data['foto_koleksi'];
}

// Menyiapkan deskripsi
$deskripsi = !empty($data['deskripsi'])
    ? preg_split('/\r\n|\r|\n/', $data['deskripsi'])
    : ['Informasi koleksi belum tersedia.'];

// Menyiapkan isi halaman
$isi = [
    'video' => $link_video,
    'pdf' => $data['file_pdf'] ?? '',
    'deskripsi' => $deskripsi,
    'spesifikasi' => $spesifikasi,
    'foto' => $foto
];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($judul); ?></title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include 'header.php'; ?>

<main class="detail-page">

    <a href="Instrumen_Dokumentasi_Astronomi.php" class="back-button">
        &larr; Back to Collection
    </a>

    <h1 class="detail-topic">
        <?php echo htmlspecialchars($judul); ?>
    </h1>

    <section class="detail-main">

        <!-- KOLOM KIRI: VIDEO DAN DESKRIPSI -->
        <div class="detail-left">

            <div class="detail-video">

                <?php if (!empty($isi['video'])) { ?>

                    <iframe
                        width="560"
                        height="315"
                        src="<?php echo htmlspecialchars($isi['video']); ?>"
                        title="Video <?php echo htmlspecialchars($judul); ?>"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>

                <?php } else { ?>

                    <p>Dokumentasi video belum tersedia.</p>

                <?php } ?>

            </div>

            <!-- DESCRIPTION HANYA SATU -->
            <section class="description">

                <h2>Description</h2>

                <?php foreach ($isi['deskripsi'] as $paragraf) { ?>

                    <p><?php echo htmlspecialchars($paragraf); ?></p>

                <?php } ?>

            </section>

        </div>

        <!-- KOLOM KANAN: DETAIL DAN SPESIFIKASI -->
        <div class="detail-information">

            <h2>Detail</h2>

            <p>
                <strong>Nama Koleksi:</strong><br>
                <?php echo htmlspecialchars($judul); ?>
            </p>

            <p>
                <strong>Tahun Pemasangan:</strong><br>
                <?php echo htmlspecialchars($data['tahun_pemasangan'] ?? '-'); ?>
            </p>

            <p>
                <strong>Nomor Inventaris:</strong><br>
                <?php echo htmlspecialchars($data['nomor_inventaris'] ?? '-'); ?>
            </p>

            <p>
                <strong>Kategori:</strong><br>
                <?php echo htmlspecialchars($data['kategori'] ?? '-'); ?>
            </p>

            <?php foreach ($isi['spesifikasi'] as $nama => $nilai) { ?>

                <p>
                    <strong><?php echo htmlspecialchars($nama); ?>:</strong><br>
                    <?php echo htmlspecialchars($nilai); ?>
                </p>

            <?php } ?>

        </div>

    </section>

    <!-- TOMBOL SHARE DAN DOWNLOAD -->
    <section class="detail-actions">

        <button
            type="button"
            onclick="navigator.clipboard.writeText(window.location.href).then(() => alert('Link berhasil disalin!'))"
            class="share-button">
            Share
        </button>

        <?php
        $pdf_tersedia = !empty($isi['pdf']) &&
            (
                preg_match('/^https?:\/\//i', $isi['pdf']) ||
                is_file($isi['pdf'])
            );
        ?>

        <?php if ($pdf_tersedia) { ?>

            <a href="<?php echo htmlspecialchars($isi['pdf']); ?>"
               download
               class="share-button">
                Download
            </a>

        <?php } ?>

    </section>

    <!-- GALERI FOTO -->
    <section class="collection-gallery">

        <h2>Foto Koleksi</h2>

        <div class="gallery-images">

            <?php if (!empty($isi['foto'])) { ?>

                <?php foreach ($isi['foto'] as $foto) { ?>

                    <img
                        src="<?php echo htmlspecialchars($foto); ?>"
                        alt="<?php echo htmlspecialchars($judul); ?>">

                <?php } ?>

            <?php } else { ?>

                <p>Foto koleksi belum tersedia.</p>

            <?php } ?>

        </div>

    </section>

</main>

<?php include 'footer.php'; ?>

</body>
</html>
