
<?php
require_once 'koneksi.php';

$kata_kunci = trim($_GET['kata-kunci'] ?? '');
$jenis_instrumen = $_GET['jenis-instrumen'] ?? '';

$sql = "
    SELECT tabel_koleksi.*, kategori.nama_kategori
    FROM tabel_koleksi
    LEFT JOIN kategori
    ON tabel_koleksi.id_kategori_fk = kategori.id_kategori
    WHERE 1=1
";

if ($kata_kunci !== '') {
    $kata_array = preg_split('/\s+/', strtolower($kata_kunci));

    foreach ($kata_array as $kata_item) {
        if ($kata_item === 'teleskop') {
            continue;
        }

        $kata_item = mysqli_real_escape_string($conn, $kata_item);

        $sql .= "
            AND (
                LOWER(judul_koleksi) LIKE '%$kata_item%'
                OR LOWER(nomor_inventaris) LIKE '%$kata_item%'
                OR LOWER(nama_kategori) LIKE '%$kata_item%'
                OR CAST(tahun_pemasangan AS CHAR) LIKE '%$kata_item%'
            )
        ";
    }
}

if ($jenis_instrumen === 'refraktor') {
    $sql .= " AND judul_koleksi = 'Teleskop Refraktor Ganda Zeiss'";
} elseif ($jenis_instrumen === 'robotik') {
    $sql .= " AND judul_koleksi = 'Bosscha Robotic Telescope (BRT)'";
} elseif ($jenis_instrumen === 'survei') {
    $sql .= " AND judul_koleksi = 'Teleskop STEVia'";
}

$sql .= " ORDER BY id_koleksi ASC";

$query = mysqli_query($conn, $sql);

if (!$query) {
    die("Gagal mengambil data koleksi: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instrumen Dokumentasi Astronomi</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include 'header.php'; ?>

<main>

    <section class="hero">

        <div class="hero-background">
            <img src="Image/Observatorium-Bosscha-Lembang-1.jpg"
                 alt="Observatorium Bosscha">
        </div>

        <div class="hero-overlay"></div>

        <div class="hero-content">

        

            <div class="hero-text">
                <span class="small-line"></span>

                <h1>Instrumen Dokumentasi Astronomi</h1>

                <p>
                    Berbagai macam instrumen (Teleskop) yang digunakan
                    dalam Observatorium Bosscha untuk mengamati dan
                    mendokumentasikan kegiatan astronomi.
                </p>
            </div>

        </div>
    </section>

    <section class="filter-section">

        <form action="Instrumen_Dokumentasi_Astronomi.php" method="get">

            <div class="form-group">
                <label for="kata-kunci">Kata kunci instrumen</label>

                <input
                    type="text"
                    id="kata-kunci"
                    name="kata-kunci"
                    placeholder="Contoh: teleskop Zeiss"
                    value="<?php echo htmlspecialchars($kata_kunci); ?>"
                >
            </div>

            <div class="form-group">
                <label for="jenis-instrumen">Jenis instrumen</label>

                <select id="jenis-instrumen" name="jenis-instrumen">

                    <option value="">Semua instrumen</option>

                    <option value="refraktor"
                        <?php if ($jenis_instrumen == 'refraktor') echo 'selected'; ?>>
                        Teleskop refraktor (Zeiss)
                    </option>

                    <option value="robotik"
                        <?php if ($jenis_instrumen == 'robotik') echo 'selected'; ?>>
                        Teleskop robotik (BRT)
                    </option>

                    <option value="survei"
                        <?php if ($jenis_instrumen == 'survei') echo 'selected'; ?>>
                        Teleskop survei (STEVia)
                    </option>

                </select>
            </div>

            <div class="form-buttons">
                <button type="submit">Kirim Pencarian</button>

                <a href="Instrumen_Dokumentasi_Astronomi.php"
                   class="reset-button">
                    Reset
                </a>
            </div>

        </form>

    </section>

    <section class="collection-section">

        <h2>Instrumen Astronomi (Teleskop)</h2>

        <div class="collection-list">

            <?php while ($data = mysqli_fetch_assoc($query)) { ?>

                <?php
                // Mengambil foto dari database
                $foto = $data['foto_koleksi'] ?? '';

                // Foto cadangan untuk koleksi lama
                if (empty($foto)) {
                    if ($data['judul_koleksi'] == 'Teleskop Refraktor Ganda Zeiss') {
                        $foto = 'https://bosscha.itb.ac.id/id/tentang/instrumen/zeiss/zeiss4.jpg';
                    } elseif ($data['judul_koleksi'] == 'Bosscha Robotic Telescope (BRT)') {
                        $foto = 'Image/brt.jpg';
                    } elseif ($data['judul_koleksi'] == 'Teleskop STEVia') {
                        $foto = 'https://bosscha.itb.ac.id/id/tentang/instrumen/stevia/stevia1.jpeg';
                    }
                }

                // Mengambil deskripsi dari database
                $deskripsi = $data['deskripsi'] ?? '';

                // Deskripsi cadangan untuk koleksi lama
                if (empty(trim($deskripsi))) {
                    if ($data['judul_koleksi'] == 'Teleskop Refraktor Ganda Zeiss') {
                        $deskripsi = 'Teleskop refraktor ganda yang menjadi salah satu instrumen utama Observatorium Bosscha sejak tahun 1928.';
                    } elseif ($data['judul_koleksi'] == 'Bosscha Robotic Telescope (BRT)') {
                        $deskripsi = 'Teleskop yang dapat berjalan secara otomatis dan beradaptasi terhadap kondisi langit dan lingkungan.';
                    } elseif ($data['judul_koleksi'] == 'Teleskop STEVia') {
                        $deskripsi = 'Teleskop survei yang digunakan untuk mendukung pengamatan eksoplanet dan bintang variabel.';
                    } else {
                        $deskripsi = 'Informasi mengenai koleksi ini dapat dilihat pada halaman detail koleksi.';
                    }
                }
                ?>

                <article class="collection-card">

                    <p>
                        <strong>Tahun Pemasangan:</strong>
                        <?php
                        echo htmlspecialchars($data['tahun_pemasangan'] ?? '-');
                        ?>
                    </p>

                    <div class="collection-item">

                        <h3>
                            <?php echo htmlspecialchars($data['judul_koleksi']); ?>
                        </h3>

                        <?php if (!empty($foto)) { ?>

                            <img
                                src="<?php echo htmlspecialchars($foto); ?>"
                                alt="<?php echo htmlspecialchars($data['judul_koleksi']); ?>"
                                width="600"
                                height="400"
                            >

                        <?php } ?>

                    </div>

                    <p>
                        <?php echo nl2br(htmlspecialchars($deskripsi)); ?>
                    </p>

                    <a href="detail_koleksi.php?id=<?php echo $data['id_koleksi']; ?>"
                       class="more-information">
                        More Information &gt;
                    </a>

                </article>

            <?php } ?>

        </div>

    </section>

</main>

<?php include 'footer.php'; ?>

</body>
</html>
