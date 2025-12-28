<?php
/**
 * Dashboard Admin
 * Halaman utama setelah login admin
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

// Cek apakah sudah login
requireLogin();

// Ambil data user yang sedang login
$currentUser = getCurrentUser();

// Ambil statistik
$total_berita = fetchOne("SELECT COUNT(*) as total FROM berita");
$total_galeri = fetchOne("SELECT COUNT(*) as total FROM galeri WHERE status = 'aktif'");
$total_layanan = fetchOne("SELECT COUNT(*) as total FROM layanan");
$berita_publish = fetchOne("SELECT COUNT(*) as total FROM berita WHERE status = 'publish'");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Desa Lantek Barat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        .stat-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <div class="admin-layout">
        <?php require_once __DIR__ . '/layout/sidebar.php'; ?>
        
        <div class="admin-content">
            <?php require_once __DIR__ . '/layout/header.php'; ?>
            
            <div class="content-wrapper">
                <!-- Alert Logout Success -->
                <?php if (isset($_GET['logout']) && $_GET['logout'] === 'success'): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Anda telah berhasil logout.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="mb-1">Dashboard</h2>
                        <p class="text-muted mb-0">Selamat datang, <?php echo htmlspecialchars($currentUser['nama_lengkap']); ?>!</p>
                    </div>
                </div>

                <!-- Statistik -->
                <div class="row g-4 mb-4">
                    <div class="col-md-3 col-sm-6">
                        <div class="stat-card">
                            <div class="stat-label">Total Berita</div>
                            <div class="stat-number"><?php echo number_format($total_berita['total']); ?></div>
                            <small class="text-muted"><?php echo number_format($berita_publish['total']); ?> Published</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="stat-card">
                            <div class="stat-label">Total Galeri</div>
                            <div class="stat-number"><?php echo number_format($total_galeri['total']); ?></div>
                            <small class="text-muted">Foto aktif</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="stat-card">
                            <div class="stat-label">Total Layanan</div>
                            <div class="stat-number"><?php echo number_format($total_layanan['total']); ?></div>
                            <small class="text-muted">Layanan publik</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="stat-card">
                            <div class="stat-label">Role</div>
                            <div class="stat-number" style="font-size: 1.5rem;">
                                <?php echo strtoupper($currentUser['role']); ?>
                            </div>
                            <small class="text-muted"><?php echo htmlspecialchars($currentUser['username']); ?></small>
                        </div>
                    </div>
                </div>

                <!-- Quick Info -->
                <div class="row">
                    <div class="col-12">
                        <div class="admin-card">
                            <div class="card-header">
                                <h5 class="mb-0">Informasi Cepat</h5>
                            </div>
                            <div class="card-body">
                                <p class="text-muted mb-0">
                                    Gunakan menu sidebar di sebelah kiri untuk mengelola konten website. 
                                    Anda dapat mengedit halaman home, berita, galeri, layanan, dan profil desa.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="assets/js/admin.js"></script>
</body>

</html>
