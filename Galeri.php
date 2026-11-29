
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Galeri | Observatorium Bosscha</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <!-- HERO GALERI -->
    <section class="gallery-hero">
        <img src="Image/Bosscha_Observatory.jpg" alt="Observatorium Bosscha">

        <div class="gallery-hero-content">
            <span>DOKUMENTASI OBSERVATORIUM</span>
            <h1>Galeri Observatorium Bosscha</h1>
            <p>
                Kumpulan dokumentasi dan berbagai sudut
                Observatorium Bosscha.
            </p>
        </div>
    </section>

    <!-- ISI GALERI -->
    <main class="gallery-main">

        <section class="photo-gallery">

            <div class="photo-gallery-heading">
                <span>DOKUMENTASI</span>
                <h2>Galeri Foto</h2>
                <p>Dokumentasi Observatorium Bosscha dalam berbagai momen.</p>
            </div>

            <div class="photo-grid">

    <?php
    $folder = "Image/galeri/";

    $foto = glob($folder . "*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}", GLOB_BRACE);

    foreach ($foto as $gambar) {
    ?>

        <img src="<?php echo $gambar; ?>" alt="Foto Observatorium Bosscha">

    <?php } ?>

</div>

        </section>

    </main>

    <?php include 'footer.php'; ?>

</body>
</html>
