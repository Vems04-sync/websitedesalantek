<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

requireLogin();
$currentUser = getCurrentUser();

$error_message = '';
$success_message = '';
$type = isset($_GET['type']) ? $_GET['type'] : '';

if (!in_array($type, ['visi', 'misi', 'sejarah', 'geografis'])) {
    header('Location: index.php');
    exit();
}

$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($type === 'visi') {
        $konten = isset($_POST['konten']) ? trim($_POST['konten']) : '';
        if (empty($konten)) {
            $error_message = 'Visi harus diisi!';
        } else {
            $existing = fetchOne("SELECT * FROM profile_desa WHERE kategori = 'visi' AND status = 'aktif' LIMIT 1");
            if ($existing) {
                $stmt = $conn->prepare("UPDATE profile_desa SET konten = ? WHERE id = ?");
                $stmt->bind_param("si", $konten, $existing['id']);
            } else {
                $judul = 'Visi Desa';
                $stmt = $conn->prepare("INSERT INTO profile_desa (kategori, judul, konten, status) VALUES ('visi', ?, ?, 'aktif')");
                $stmt->bind_param("ss", $judul, $konten);
            }
            if ($stmt->execute()) {
                $success_message = 'Visi berhasil diperbarui!';
            } else {
                $error_message = 'Gagal memperbarui visi: ' . $stmt->error;
            }
            $stmt->close();
        }
    } elseif ($type === 'misi') {
        // Hapus misi lama
        $conn->query("DELETE FROM profile_desa WHERE kategori = 'misi'");
        
        // Insert misi baru
        $misi_items = isset($_POST['misi']) ? $_POST['misi'] : [];
        $success = true;
        foreach ($misi_items as $index => $misi_text) {
            if (!empty(trim($misi_text))) {
                $judul = 'Misi ' . ($index + 1);
                $stmt = $conn->prepare("INSERT INTO profile_desa (kategori, judul, konten, urutan, status) VALUES ('misi', ?, ?, ?, 'aktif')");
                $urutan = $index + 1;
                $stmt->bind_param("ssi", $judul, $misi_text, $urutan);
                if (!$stmt->execute()) {
                    $success = false;
                    $error_message = 'Gagal menyimpan misi: ' . $stmt->error;
                }
                $stmt->close();
            }
        }
        if ($success) {
            $success_message = 'Misi berhasil diperbarui!';
        }
    } elseif ($type === 'sejarah') {
        $konten = isset($_POST['konten']) ? trim($_POST['konten']) : '';
        if (empty($konten)) {
            $error_message = 'Sejarah harus diisi!';
        } else {
            $existing = fetchOne("SELECT * FROM profile_desa WHERE kategori = 'sejarah' AND status = 'aktif' LIMIT 1");
            if ($existing) {
                $stmt = $conn->prepare("UPDATE profile_desa SET konten = ? WHERE id = ?");
                $stmt->bind_param("si", $konten, $existing['id']);
            } else {
                $judul = 'Sejarah Desa';
                $stmt = $conn->prepare("INSERT INTO profile_desa (kategori, judul, konten, status) VALUES ('sejarah', ?, ?, 'aktif')");
                $stmt->bind_param("ss", $judul, $konten);
            }
            if ($stmt->execute()) {
                $success_message = 'Sejarah berhasil diperbarui!';
            } else {
                $error_message = 'Gagal memperbarui sejarah: ' . $stmt->error;
            }
            $stmt->close();
        }
    } elseif ($type === 'geografis') {
        $luas = isset($_POST['luas_wilayah']) ? trim($_POST['luas_wilayah']) : '';
        $penduduk = isset($_POST['jumlah_penduduk']) ? trim($_POST['jumlah_penduduk']) : '';
        $koordinat = isset($_POST['koordinat_geografis']) ? trim($_POST['koordinat_geografis']) : '';
        $ketinggian = isset($_POST['ketinggian']) ? trim($_POST['ketinggian']) : '';
        $batas_utara = isset($_POST['batas_utara']) ? trim($_POST['batas_utara']) : '';
        $batas_selatan = isset($_POST['batas_selatan']) ? trim($_POST['batas_selatan']) : '';
        $batas_timur = isset($_POST['batas_timur']) ? trim($_POST['batas_timur']) : '';
        $batas_barat = isset($_POST['batas_barat']) ? trim($_POST['batas_barat']) : '';
        $kepadatan = isset($_POST['kepadatan_penduduk']) ? trim($_POST['kepadatan_penduduk']) : '';
        
        $existing = fetchOne("SELECT * FROM profile_desa_geografis LIMIT 1");
        if ($existing) {
            $stmt = $conn->prepare("UPDATE profile_desa_geografis SET luas_wilayah = ?, jumlah_penduduk = ?, koordinat_geografis = ?, ketinggian = ?, batas_utara = ?, batas_selatan = ?, batas_timur = ?, batas_barat = ?, kepadatan_penduduk = ?");
            $stmt->bind_param("sssssssss", $luas, $penduduk, $koordinat, $ketinggian, $batas_utara, $batas_selatan, $batas_timur, $batas_barat, $kepadatan);
        } else {
            $stmt = $conn->prepare("INSERT INTO profile_desa_geografis (luas_wilayah, jumlah_penduduk, koordinat_geografis, ketinggian, batas_utara, batas_selatan, batas_timur, batas_barat, kepadatan_penduduk) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssssss", $luas, $penduduk, $koordinat, $ketinggian, $batas_utara, $batas_selatan, $batas_timur, $batas_barat, $kepadatan);
        }
        if ($stmt->execute()) {
            $success_message = 'Data geografis berhasil diperbarui!';
        } else {
            $error_message = 'Gagal memperbarui data geografis: ' . $stmt->error;
        }
        $stmt->close();
    }
}

// Load data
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
    <title>Edit <?php echo ucfirst($type); ?> - Admin</title>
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
                        <h2 class="mb-1">Edit <?php echo ucfirst($type); ?></h2>
                        <p class="text-muted mb-0">Edit <?php echo $type; ?> desa</p>
                    </div>
                    <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
                </div>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>

                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
                <?php endif; ?>

                <div class="admin-card">
                    <div class="card-body">
                        <?php if ($type === 'visi'): ?>
                            <form method="post">
                                <div class="mb-3">
                                    <label class="form-label">Visi Desa *</label>
                                    <textarea class="form-control" name="konten" rows="5" required><?php echo htmlspecialchars($visi['konten'] ?? ''); ?></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </form>
                        <?php elseif ($type === 'misi'): ?>
                            <form method="post" id="misiForm">
                                <div id="misiContainer">
                                    <?php if (!empty($misi_list)): ?>
                                        <?php foreach ($misi_list as $misi): ?>
                                            <div class="mb-3 misi-item">
                                                <label class="form-label">Misi <?php echo $misi['urutan']; ?></label>
                                                <div class="input-group">
                                                    <textarea class="form-control" name="misi[]" rows="2"><?php echo htmlspecialchars($misi['konten']); ?></textarea>
                                                    <button type="button" class="btn btn-outline-danger remove-misi">Hapus</button>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="mb-3 misi-item">
                                            <label class="form-label">Misi 1</label>
                                            <div class="input-group">
                                                <textarea class="form-control" name="misi[]" rows="2"></textarea>
                                                <button type="button" class="btn btn-outline-danger remove-misi">Hapus</button>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <button type="button" class="btn btn-outline-primary mb-3" id="addMisi">+ Tambah Misi</button>
                                <br>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </form>
                        <?php elseif ($type === 'sejarah'): ?>
                            <form method="post">
                                <div class="mb-3">
                                    <label class="form-label">Sejarah Desa *</label>
                                    <textarea class="form-control" name="konten" rows="15" required><?php echo htmlspecialchars($sejarah['konten'] ?? ''); ?></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </form>
                        <?php elseif ($type === 'geografis'): ?>
                            <form method="post">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Luas Wilayah</label>
                                        <input type="text" class="form-control" name="luas_wilayah" value="<?php echo htmlspecialchars($geografis['luas_wilayah'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Jumlah Penduduk</label>
                                        <input type="text" class="form-control" name="jumlah_penduduk" value="<?php echo htmlspecialchars($geografis['jumlah_penduduk'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Koordinat Geografis</label>
                                        <input type="text" class="form-control" name="koordinat_geografis" value="<?php echo htmlspecialchars($geografis['koordinat_geografis'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Ketinggian</label>
                                        <input type="text" class="form-control" name="ketinggian" value="<?php echo htmlspecialchars($geografis['ketinggian'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Batas Utara</label>
                                        <input type="text" class="form-control" name="batas_utara" value="<?php echo htmlspecialchars($geografis['batas_utara'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Batas Selatan</label>
                                        <input type="text" class="form-control" name="batas_selatan" value="<?php echo htmlspecialchars($geografis['batas_selatan'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Batas Timur</label>
                                        <input type="text" class="form-control" name="batas_timur" value="<?php echo htmlspecialchars($geografis['batas_timur'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Batas Barat</label>
                                        <input type="text" class="form-control" name="batas_barat" value="<?php echo htmlspecialchars($geografis['batas_barat'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Kepadatan Penduduk</label>
                                    <input type="text" class="form-control" name="kepadatan_penduduk" value="<?php echo htmlspecialchars($geografis['kepadatan_penduduk'] ?? ''); ?>">
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/../layout/footer.php'; ?>
    <script>
        if (document.getElementById('pageTitle')) {
            document.getElementById('pageTitle').textContent = 'Edit <?php echo ucfirst($type); ?>';
        }
        
        <?php if ($type === 'misi'): ?>
        let misiCount = <?php echo count($misi_list); ?>;
        document.getElementById('addMisi').addEventListener('click', function() {
            misiCount++;
            const container = document.getElementById('misiContainer');
            const newItem = document.createElement('div');
            newItem.className = 'mb-3 misi-item';
            newItem.innerHTML = `
                <label class="form-label">Misi ${misiCount}</label>
                <div class="input-group">
                    <textarea class="form-control" name="misi[]" rows="2"></textarea>
                    <button type="button" class="btn btn-outline-danger remove-misi">Hapus</button>
                </div>
            `;
            container.appendChild(newItem);
        });
        
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-misi')) {
                if (document.querySelectorAll('.misi-item').length > 1) {
                    e.target.closest('.misi-item').remove();
                } else {
                    alert('Minimal harus ada 1 misi');
                }
            }
        });
        <?php endif; ?>
    </script>
</body>
</html>

