<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

requireLogin();
$currentUser = getCurrentUser();

$visi = fetchOne("SELECT * FROM profile_desa WHERE kategori = 'visi' AND status = 'aktif' LIMIT 1");
$misi_list = fetchAll("SELECT * FROM profile_desa WHERE kategori = 'misi' AND status = 'aktif' ORDER BY urutan ASC");
$sejarah = fetchOne("SELECT * FROM profile_desa WHERE kategori = 'sejarah' AND status = 'aktif' LIMIT 1");
$geografis = fetchOne("SELECT * FROM profile_desa_geografis LIMIT 1");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Profil Desa - Admin</title>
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
                        <h2 class="mb-1">Kelola Profil Desa</h2>
                        <p class="text-muted mb-0">Edit visi, misi, sejarah, dan data geografis desa</p>
                    </div>
                    <a href="../profile_desa.php" target="_blank" class="btn btn-outline-primary">Preview</a>
                </div>

                <div class="row g-4">
                    <!-- Visi -->
                    <div class="col-md-6">
                        <div class="admin-card">
                            <div class="card-header">
                                <h5 class="mb-0">Visi Desa</h5>
                            </div>
                            <div class="card-body">
                                <?php if ($visi): ?>
                                    <p><?php echo nl2br(htmlspecialchars($visi['konten'])); ?></p>
                                <?php else: ?>
                                    <p class="text-muted">Belum ada visi</p>
                                <?php endif; ?>
                                <a href="edit.php?type=visi" class="btn btn-sm btn-primary">Edit Visi</a>
                            </div>
                        </div>
                    </div>

                    <!-- Misi -->
                    <div class="col-md-6">
                        <div class="admin-card">
                            <div class="card-header">
                                <h5 class="mb-0">Misi Desa</h5>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($misi_list)): ?>
                                    <ol>
                                        <?php foreach ($misi_list as $misi): ?>
                                            <li><?php echo htmlspecialchars($misi['konten']); ?></li>
                                        <?php endforeach; ?>
                                    </ol>
                                <?php else: ?>
                                    <p class="text-muted">Belum ada misi</p>
                                <?php endif; ?>
                                <a href="edit.php?type=misi" class="btn btn-sm btn-primary">Edit Misi</a>
                            </div>
                        </div>
                    </div>

                    <!-- Sejarah -->
                    <div class="col-md-6">
                        <div class="admin-card">
                            <div class="card-header">
                                <h5 class="mb-0">Sejarah Desa</h5>
                            </div>
                            <div class="card-body">
                                <?php if ($sejarah): ?>
                                    <p><?php echo nl2br(htmlspecialchars(substr($sejarah['konten'], 0, 200))); ?>...</p>
                                <?php else: ?>
                                    <p class="text-muted">Belum ada sejarah</p>
                                <?php endif; ?>
                                <a href="edit.php?type=sejarah" class="btn btn-sm btn-primary">Edit Sejarah</a>
                            </div>
                        </div>
                    </div>

                    <!-- Geografis -->
                    <div class="col-md-6">
                        <div class="admin-card">
                            <div class="card-header">
                                <h5 class="mb-0">Data Geografis</h5>
                            </div>
                            <div class="card-body">
                                <?php if ($geografis): ?>
                                    <p><strong>Luas:</strong> <?php echo htmlspecialchars($geografis['luas_wilayah']); ?></p>
                                    <p><strong>Penduduk:</strong> <?php echo htmlspecialchars($geografis['jumlah_penduduk']); ?></p>
                                <?php else: ?>
                                    <p class="text-muted">Belum ada data geografis</p>
                                <?php endif; ?>
                                <a href="edit.php?type=geografis" class="btn btn-sm btn-primary">Edit Geografis</a>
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
            document.getElementById('pageTitle').textContent = 'Kelola Profil Desa';
        }
    </script>
</body>
</html>

