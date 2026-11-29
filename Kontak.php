<?php
// Tidak membutuhkan koneksi database
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak | Observatorium Bosscha</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <!-- HERO KONTAK -->
    <section class="gallery-hero">
        <img src="Image/Bosscha_Observatory.jpg" alt="Observatorium Bosscha">

        <div class="gallery-hero-content">
            <span>HUBUNGI KAMI</span>
            <h1>Kontak Observatorium Bosscha</h1>
            <p>
                Temukan informasi dan lokasi Observatorium Bosscha
                untuk mengenal lebih dekat pusat astronomi Indonesia.
            </p>
        </div>
    </section>

    <!-- INFORMASI KONTAK -->
    <main class="kontak-container">

        <div class="kontak-heading">
            <span>INFORMASI</span>
            <h2>Terhubung dengan<br>Observatorium Bosscha</h2>
            <p>
                Berikut informasi yang dapat digunakan untuk
                menghubungi dan mengunjungi Observatorium Bosscha.
            </p>
        </div>

        <div class="kontak-content">

            <div class="kontak-info">

                <div class="kontak-item">
                    <span>01 — ALAMAT</span>
                    <h3>Observatorium Bosscha</h3>
                    <p>
                        Jalan Peneropongan Bintang,
                        Lembang, Kabupaten Bandung Barat,
                        Jawa Barat, Indonesia.
                    </p>
                </div>

                <div class="kontak-item">
                    <span>02 — WEBSITE</span>
                    <h3>Situs Resmi</h3>
                    <p>
                        <a href="https://bosscha.itb.ac.id/"
                           target="_blank">
                            bosscha.itb.ac.id
                        </a>
                    </p>
                </div>

                <div class="kontak-item">
                    <span>03 — LOKASI</span>
                    <h3>Kunjungi Kami</h3>
                    <p>
                        Lihat lokasi Observatorium Bosscha melalui
                        Google Maps.
                    </p>

                    <a class="kontak-button"
                       href="https://www.google.com/maps/search/?api=1&query=Observatorium+Bosscha"
                       target="_blank">
                        Buka Google Maps &rarr;
                    </a>
                </div>

            </div>

            <div class="kontak-image">
                <img src="Image/Bosscha_Observatory.jpg"
                     alt="Bangunan Observatorium Bosscha">
            </div>

        </div>

    </main>

    <?php include 'footer.php'; ?>

</body>
</html>