<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

requireLogin();
$currentUser = getCurrentUser();

$penduduk = fetchOne("SELECT * FROM infografis_penduduk WHERE tahun = 2024 LIMIT 1");
$penduduk_detail = fetchAll("SELECT * FROM infografis_penduduk_detail WHERE tahun = 2024 ORDER BY urutan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Infografis - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php require_once __DIR__ . '/../layout/sidebar.php'; ?>
        
        <div class="admin-content">
            <?php require_once __DIR__ . '/../layout/header.php'; ?>
            
            <div class="content-wrapper">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="mb-1">Kelola Infografis</h2>
                        <p class="text-muted mb-0">Kelola data infografis desa</p>
                    </div>
                    <a href="../infografis.php" target="_blank" class="btn btn-outline-primary">Preview</a>
                </div>

                <div class="row g-4">
                    <!-- Data Penduduk -->
                    <div class="col-12">
                        <div class="admin-card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Data Penduduk</h5>
                                <a href="edit.php?type=penduduk" class="btn btn-sm btn-primary">Edit Data Penduduk</a>
                            </div>
                            <div class="card-body">
                                <?php if ($penduduk): ?>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <p><strong>Total Penduduk:</strong><br><?php echo number_format($penduduk['total_penduduk']); ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <p><strong>Laki-laki:</strong><br><?php echo number_format($penduduk['laki_laki']); ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <p><strong>Perempuan:</strong><br><?php echo number_format($penduduk['perempuan']); ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <p><strong>Kepala Keluarga:</strong><br><?php echo number_format($penduduk['kepala_keluarga']); ?></p>
                                        </div>
                                    </div>
                                    <?php if (!empty($penduduk_detail)): ?>
                                        <hr>
                                        <h6>Distribusi Berdasarkan Umur:</h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Kelompok Umur</th>
                                                        <th>Laki-laki</th>
                                                        <th>Perempuan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($penduduk_detail as $detail): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($detail['kelompok_umur']); ?></td>
                                                            <td><?php echo number_format($detail['laki_laki']); ?></td>
                                                            <td><?php echo number_format($detail['perempuan']); ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <p class="text-muted">Belum ada data penduduk</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- APB Desa -->
                    <div class="col-md-6">
                        <div class="admin-card">
                            <div class="card-header">
                                <h5 class="mb-0">APB Desa</h5>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">Fitur APB Desa akan segera hadir</p>
                                <a href="edit.php?type=apb" class="btn btn-sm btn-primary">Kelola APB</a>
                            </div>
                        </div>
                    </div>

                    <!-- Bansos -->
                    <div class="col-md-6">
                        <div class="admin-card">
                            <div class="card-header">
                                <h5 class="mb-0">Bantuan Sosial</h5>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">Fitur Bansos akan segera hadir</p>
                                <a href="edit.php?type=bansos" class="btn btn-sm btn-primary">Kelola Bansos</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/../layout/footer.php'; ?>
    <script>
        if (document.getElementById('pageTitle')) {
            document.getElementById('pageTitle').textContent = 'Kelola Infografis';
        }
    </script>
</body>
</html>

