<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

requireLogin();
$currentUser = getCurrentUser();

$error_message = '';
$success_message = '';
$type = isset($_GET['type']) ? $_GET['type'] : '';

if (!in_array($type, ['penduduk', 'apb', 'bansos'])) {
    header('Location: index.php');
    exit();
}

$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $type === 'penduduk') {
    $total = isset($_POST['total_penduduk']) ? intval($_POST['total_penduduk']) : 0;
    $laki = isset($_POST['laki_laki']) ? intval($_POST['laki_laki']) : 0;
    $perempuan = isset($_POST['perempuan']) ? intval($_POST['perempuan']) : 0;
    $kk = isset($_POST['kepala_keluarga']) ? intval($_POST['kepala_keluarga']) : 0;
    $tahun = 2024;
    
    // Update atau insert data penduduk
    $existing = fetchOne("SELECT * FROM infografis_penduduk WHERE tahun = $tahun");
    if ($existing) {
        $stmt = $conn->prepare("UPDATE infografis_penduduk SET total_penduduk = ?, laki_laki = ?, perempuan = ?, kepala_keluarga = ? WHERE tahun = ?");
        $stmt->bind_param("iiiii", $total, $laki, $perempuan, $kk, $tahun);
    } else {
        $stmt = $conn->prepare("INSERT INTO infografis_penduduk (total_penduduk, laki_laki, perempuan, kepala_keluarga, tahun) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iiiii", $total, $laki, $perempuan, $kk, $tahun);
    }
    
    if ($stmt->execute()) {
        // Update detail distribusi umur
        $conn->query("DELETE FROM infografis_penduduk_detail WHERE tahun = $tahun");
        
        $kelompok_umur = isset($_POST['kelompok_umur']) ? $_POST['kelompok_umur'] : [];
        $laki_detail = isset($_POST['laki_detail']) ? $_POST['laki_detail'] : [];
        $perempuan_detail = isset($_POST['perempuan_detail']) ? $_POST['perempuan_detail'] : [];
        
        foreach ($kelompok_umur as $index => $umur) {
            if (!empty(trim($umur))) {
                $l = isset($laki_detail[$index]) ? intval($laki_detail[$index]) : 0;
                $p = isset($perempuan_detail[$index]) ? intval($perempuan_detail[$index]) : 0;
                $urutan = $index + 1;
                $stmt2 = $conn->prepare("INSERT INTO infografis_penduduk_detail (kelompok_umur, laki_laki, perempuan, tahun, urutan) VALUES (?, ?, ?, ?, ?)");
                $stmt2->bind_param("siiii", $umur, $l, $p, $tahun, $urutan);
                $stmt2->execute();
                $stmt2->close();
            }
        }
        
        $success_message = 'Data penduduk berhasil diperbarui!';
    } else {
        $error_message = 'Gagal memperbarui data: ' . $stmt->error;
    }
    $stmt->close();
}

$penduduk = fetchOne("SELECT * FROM infografis_penduduk WHERE tahun = 2024 LIMIT 1");
$penduduk_detail = fetchAll("SELECT * FROM infografis_penduduk_detail WHERE tahun = 2024 ORDER BY urutan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Infografis - Admin</title>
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
                        <h2 class="mb-1">Edit Data <?php echo ucfirst($type); ?></h2>
                        <p class="text-muted mb-0">Edit data infografis</p>
                    </div>
                    <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
                </div>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>

                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
                <?php endif; ?>

                <?php if ($type === 'penduduk'): ?>
                    <div class="admin-card">
                        <div class="card-body">
                            <form method="post">
                                <h5 class="mb-3">Data Umum Penduduk</h5>
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Total Penduduk</label>
                                        <input type="number" class="form-control" name="total_penduduk" value="<?php echo $penduduk['total_penduduk'] ?? 0; ?>" required>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Laki-laki</label>
                                        <input type="number" class="form-control" name="laki_laki" value="<?php echo $penduduk['laki_laki'] ?? 0; ?>" required>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Perempuan</label>
                                        <input type="number" class="form-control" name="perempuan" value="<?php echo $penduduk['perempuan'] ?? 0; ?>" required>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Kepala Keluarga</label>
                                        <input type="number" class="form-control" name="kepala_keluarga" value="<?php echo $penduduk['kepala_keluarga'] ?? 0; ?>" required>
                                    </div>
                                </div>
                                
                                <hr>
                                <h5 class="mb-3">Distribusi Berdasarkan Umur</h5>
                                <div id="umurContainer">
                                    <?php if (!empty($penduduk_detail)): ?>
                                        <?php foreach ($penduduk_detail as $detail): ?>
                                            <div class="row mb-3 umur-item">
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control" name="kelompok_umur[]" value="<?php echo htmlspecialchars($detail['kelompok_umur']); ?>" placeholder="Contoh: 0-17 tahun" required>
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="number" class="form-control" name="laki_detail[]" value="<?php echo $detail['laki_laki']; ?>" placeholder="Laki-laki" required>
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="number" class="form-control" name="perempuan_detail[]" value="<?php echo $detail['perempuan']; ?>" placeholder="Perempuan" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-outline-danger w-100 remove-umur">Hapus</button>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="row mb-3 umur-item">
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" name="kelompok_umur[]" placeholder="Contoh: 0-17 tahun" required>
                                            </div>
                                            <div class="col-md-3">
                                                <input type="number" class="form-control" name="laki_detail[]" placeholder="Laki-laki" required>
                                            </div>
                                            <div class="col-md-3">
                                                <input type="number" class="form-control" name="perempuan_detail[]" placeholder="Perempuan" required>
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="btn btn-outline-danger w-100 remove-umur">Hapus</button>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <button type="button" class="btn btn-outline-primary mb-3" id="addUmur">+ Tambah Kelompok Umur</button>
                                <br>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </form>
                        </div>
                    </div>
                <?php elseif ($type === 'apb'): ?>
                    <div class="admin-card">
                        <div class="card-body">
                            <p class="text-muted">Fitur APB Desa akan segera hadir</p>
                        </div>
                    </div>
                <?php elseif ($type === 'bansos'): ?>
                    <div class="admin-card">
                        <div class="card-body">
                            <p class="text-muted">Fitur Bansos akan segera hadir</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/../layout/footer.php'; ?>
    <script>
        if (document.getElementById('pageTitle')) {
            document.getElementById('pageTitle').textContent = 'Edit Infografis';
        }
        
        <?php if ($type === 'penduduk'): ?>
        document.getElementById('addUmur').addEventListener('click', function() {
            const container = document.getElementById('umurContainer');
            const newItem = document.createElement('div');
            newItem.className = 'row mb-3 umur-item';
            newItem.innerHTML = `
                <div class="col-md-4">
                    <input type="text" class="form-control" name="kelompok_umur[]" placeholder="Contoh: 0-17 tahun" required>
                </div>
                <div class="col-md-3">
                    <input type="number" class="form-control" name="laki_detail[]" placeholder="Laki-laki" required>
                </div>
                <div class="col-md-3">
                    <input type="number" class="form-control" name="perempuan_detail[]" placeholder="Perempuan" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger w-100 remove-umur">Hapus</button>
                </div>
            `;
            container.appendChild(newItem);
        });
        
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-umur')) {
                if (document.querySelectorAll('.umur-item').length > 1) {
                    e.target.closest('.umur-item').remove();
                } else {
                    alert('Minimal harus ada 1 kelompok umur');
                }
            }
        });
        <?php endif; ?>
    </script>
</body>
</html>

