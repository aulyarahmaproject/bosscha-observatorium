
<?php
date_default_timezone_set('Asia/Jakarta');

$jam_buka = 9;
$jam_tutup = 16;

$hari_ini = (int) date('N');
$jam_sekarang = (int) date('G');

$daftar_hari = [
    1 => 'Senin',
    2 => 'Selasa',
    3 => 'Rabu',
    4 => 'Kamis',
    5 => 'Jumat',
    6 => 'Sabtu',
    7 => 'Minggu'
];

$nama_hari = $daftar_hari[$hari_ini];
$waktu_sekarang = date('H.i');

if ($hari_ini == 6 || $hari_ini == 7) {
    $status = 'Tutup';
    $keterangan = 'Kunjungan umum hanya Senin sampai Jumat';
    $kelas = 'tutup';
} elseif ($jam_sekarang >= $jam_buka && $jam_sekarang < $jam_tutup) {
    $status = 'Buka';
    $keterangan = 'Kunjungan umum sedang dilayani';
    $kelas = 'buka';
} else {
    $status = 'Tutup';
    $keterangan = 'Di luar jam operasional 09.00 - 16.00 WIB';
    $kelas = 'tutup';
}
?>


<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Observatorium Bosscha</title>
        <link rel="stylesheet" href="css/style.css">    </head>
    <body>

       <?php include 'header.php'; ?>
     
     <main>

    <section class="hero">

    <!-- FOTO BACKGROUND -->
    <div class="hero-background">
        <img src="https://itb.ac.id/files/dokumentasi/_DSC0133.JPG"
             alt="Observatorium Bosscha">
    </div>

    <div class="hero-overlay"></div>

    <div class="hero-content">

        <!-- KOLOM PENCARIAN -->
        <form class="search-section" action="Instrumen_Dokumentasi_Astronomi.php" method="GET">

            <input
                type="text"
                name="kata-kunci"
                placeholder="Cari nama koleksi..."
            >

            <button type="submit">Cari</button>

        </form>

        <!-- HEADLINE -->
        <div class="hero-text">

            <span class="small-line"></span>

            <h1>Observatorium Bosscha</h1>

            <p>
                Jelajahi koleksi digital astronomi yang berisi
                dokumentasi teleskop, pelat kaca, terbitan ilmiah,
                serta sejarah dan tokoh observatorium.
            </p>

        </div>

    </div>

</section>

        <!--TOPIK-->
        <section class="topics">
            
            <!--TOPIK1-->
            <article class="topic-card">
               
                <div class="topic-image">
                    <img src="Image/zeiss4.jpg" alt="Instrumen & Dokumentasi Astronomi" width="300" height="200">
                </div>

                <div class="topic-content">
                    

                    <h2>Instrumen & Dokumentasi Astronomi</h2>
                    <p>Pelajari tentang instrumen dan dokumentasi astronomi yang digunakan di Observatorium Bosscha.</p>
                    <a href="Instrumen_Dokumentasi_Astronomi.php">Lihat Koleksi<span>-></span></a>
                </div>
            </article>

            <!--TOPIK2-->
            <article class="topic-card">
                <div class="topic-image">
                    <img src="Image/workshop pelat 001-01.webp" alt="Digitalisasi Pelat Kaca (Astrofotografi)" width="300" height="200">
                </div>

                <div class="topic-content">
                    

                    <h2>Digitalisasi Pelat Kaca (Astrofotografi)</h2>
                    <p>Jelajahi koleksi digitalisasi pelat kaca yang digunakan untuk astrofotografi di Observatorium Bosscha.</p>
                    <a href="Artikel_Liputan_Digitalisasi_PelatKaca.php">Lihat Koleksi<span>-></span></a>
                </div>
            </article>

            <!--TOPIK3-->
            <article class="topic-card">
                <div class="topic-image">
                    <img src="Image/edukasi publik.png" alt="Terbitan Ilmiah & Dokumen Edukasi Publik" width="300" height="200">
                </div>

                <div class="topic-content">
                    

                    <h2>Terbitan Ilmiah & Dokumen Edukasi Publik (Arsip Digital)</h2>
                    <p>Temukan terbitan ilmiah dan dokumen edukasi publik yang tersedia dalam arsip digital.</p>
                    <a href="Terbitan_Ilmiah_Dokumen_Edukasi_Publik.php">Lihat Koleksi<span>-></span></a>
                </div>
            </article>

           
            <!--TOPIK4-->
            <article class="topic-card">
                <div class="topic-image">
                    <img src="Image/KAR-Bosscha-dan-Voute.jpg" alt="Dokumentasi Sejarah & Tokoh (Foto & Teks)" width="300" height="200">
                </div>

                <div class="topic-content">
                    

                    <h2>Dokumentasi Sejarah & Tokoh (Foto & Teks)</h2>
                    <p>Telusuri dokumentasi sejarah dan tokoh terkait Observatorium Bosscha melalui foto dan teks.</p>
                    <a href="Dokumentasi_Sejarah_Tokoh.php">Lihat Koleksi<span>-></span></a>
                </div>

            </article>
        
        </section>

        <!--LOKASI-->
        <section class="Location">

            <div class="location-card">
                <h2>Lokasi Observatorium Bosscha</h2>
                <p>Observatorium Bosscha terletak di Lembang, Jawa Barat, Indonesia. Berikut adalah peta lokasi:</p>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.549586677146!2d107.6158674!3d-6.8245026!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e11292b0db83%3A0xc0f73eee035e3ffd!2sObservatorium%20Bosscha!5e0!3m2!1sen!2sid!4v1790406442686!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>

        </section>

        
        <section class="status-operasional">
            <h2>Status Jam Operasional</h2>
            <p class="status-subtitle">
                Layanan kunjungan umum Observatorium Bosscha
            </p>

            <div class="status-card <?php echo $kelas; ?>">
                <div class="status-utama">
                    <p>SAAT INI</p>
                    <h3><?php echo $status; ?></h3>
                    <span><?php echo $keterangan; ?></span>
                </div>

                <div class="status-detail">
                    <div>
                        <small>HARI</small>
                        <strong><?php echo $nama_hari; ?></strong>
                    </div>

                    <div>
                        <small>JAM SEKARANG</small>
                        <strong><?php echo $waktu_sekarang; ?> WIB</strong>
                    </div>

                    <div>
                        <small>JAM OPERASIONAL</small>
                        <strong>Senin–Jum, 09.00–16.00</strong>
                    </div>
                </div>
            </div>
        </section>

        
    </main>
    <!--FOOTER-->
    <?php include 'footer.php'; ?>

    </body>
</html>
