
<!-- Navbar -->
<header>
    <div class="header-content">

        <div class="logo">
            <img src="https://bosscha.itb.ac.id/img/logo.svg"
                 alt="Logo ITB"
                 width="50"
                 height="50">
        </div>

        <nav>
            <a href="Beranda_observatorium.php">Beranda</a>
            <a href="Galeri.php">Galeri</a>
            <a href="Panduan.php">Panduan</a>
            <a href="Kontak.php">Kontak</a>
        </nav>

        <!-- Tombol buka sidebar -->
        <button class="sidebar-toggle"
                type="button"
                onclick="toggleSidebar()"
                aria-label="Buka filter koleksi">
            ☰
        </button>

        <!-- Sidebar Filter -->
        <aside class="sidebar-panel" id="sidebar">

            <button class="close-sidebar" type="button" onclick="toggleSidebar()">
                ×
            </button>

            <h2>Filter Koleksi</h2>
            <div class="filter-group">
                <h3>Kategori</h3>

                <label>
                    <input type="checkbox" name="kategori" value="teleskop">
                    Teleskop
                </label>

                <label>
                    <input type="checkbox" name="kategori" value="pelat-kaca">
                    Pelat Kaca
                </label>

                <label>
                    <input type="checkbox" name="kategori" value="sejarah">
                    Sejarah & Tokoh
                </label>

                <label>
                    <input type="checkbox" name="kategori" value="terbitan">
                    Terbitan & Edukasi
                </label>
            </div>

            <div class="filter-group">
                <h3>Jenis Media</h3>

                <label>
                    <input type="checkbox" name="media" value="foto">
                    Foto
                </label>

                <label>
                    <input type="checkbox" name="media" value="artikel">
                    Artikel
                </label>

                <label>
                    <input type="checkbox" name="media" value="video">
                    Video
                </label>

                <label>
                    <input type="checkbox" name="media" value="pdf">
                    PDF / Dokumen
                </label>
            </div>

            <button class="filter-button" type="button" onclick="applyFilter()">
                Terapkan Filter
            </button>

            <button class="reset-button" type="button" onclick="resetFilter()">
                Reset Filter
            </button>

        </aside>

    </div>
</header>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    sidebar.classList.toggle("active");
}
</script>