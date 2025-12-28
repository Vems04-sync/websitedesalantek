<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="desa-navbar" role="navigation" aria-label="Main navigation">
    <a class="desa-brand" href="index.php">
        <img src="assets/image/Logo-Kabupaten-Bangkalan.png" alt="Logo Desa Lantek Barat" />
        <div>
            <div class="desa-name">DESA LANTEK BARAT</div>
            <div style="font-size:12px;">Sistem Informasi Desa</div>
        </div>
    </a>

    <!-- Hamburger menu button for mobile/tablet -->
    <button class="navbar-toggle" aria-label="Toggle navigation menu" aria-expanded="false">
        <span class="hamburger-line"></span>
        <span class="hamburger-line"></span>
        <span class="hamburger-line"></span>
    </button>

    <!-- Desktop / wide screens menu -->
    <div class="desa-nav" role="menubar" aria-label="Menu utama">
        <a href="index.php" role="menuitem" class="<?php echo $current_page === 'index.php' ? 'active' : ''; ?>">Home</a>
        <a href="profile_desa.php" role="menuitem" class="<?php echo $current_page === 'profile_desa.php' ? 'active' : ''; ?>">Profil Desa</a>
        <a href="berita.php" role="menuitem" class="<?php echo $current_page === 'berita.php' ? 'active' : ''; ?>">Berita</a>
        <a href="galeri.php" role="menuitem" class="<?php echo $current_page === 'galeri.php' ? 'active' : ''; ?>">Galeri</a>
        <a href="infografis.php" role="menuitem" class="<?php echo $current_page === 'infografis.php' ? 'active' : ''; ?>">Infografis</a>
        <a href="layanan.php" role="menuitem" class="<?php echo $current_page === 'layanan.php' ? 'active' : ''; ?>">Layanan</a>
        <!-- <a href="/kontak.php" role="menuitem">Kontak</a> -->
    </div>
</nav>