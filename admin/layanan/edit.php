<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

requireLogin();
$currentUser = getCurrentUser();

$error_message = '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$id) {
    header('Location: index.php');
    exit();
}

$layanan = fetchOne("SELECT * FROM layanan WHERE id = $id");

if (!$layanan) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_layanan = isset($_POST['nama_layanan']) ? trim($_POST['nama_layanan']) : '';
    $slug = isset($_POST['slug']) ? trim($_POST['slug']) : '';
    $deskripsi = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : '';
    $persyaratan = isset($_POST['persyaratan']) ? trim($_POST['persyaratan']) : '';
    $prosedur = isset($_POST['prosedur']) ? trim($_POST['prosedur']) : '';
    $biaya = isset($_POST['biaya']) ? trim($_POST['biaya']) : '';
    $estimasi_waktu = isset($_POST['estimasi_waktu']) ? trim($_POST['estimasi_waktu']) : '';
    $kontak = isset($_POST['kontak']) ? trim($_POST['kontak']) : '';
    $urutan = isset($_POST['urutan']) ? intval($_POST['urutan']) : 0;
    $status = isset($_POST['status']) ? $_POST['status'] : 'coming_soon';
    
    if (empty($nama_layanan)) {
        $error_message = 'Nama layanan harus diisi!';
    } else {
        $conn = getDBConnection();
        $stmt = $conn->prepare("UPDATE layanan SET nama_layanan = ?, slug = ?, deskripsi = ?, persyaratan = ?, prosedur = ?, biaya = ?, estimasi_waktu = ?, kontak = ?, urutan = ?, status = ? WHERE id = ?");
        $stmt->bind_param("ssssssssisi", $nama_layanan, $slug, $deskripsi, $persyaratan, $prosedur, $biaya, $estimasi_waktu, $kontak, $urutan, $status, $id);
        
        if ($stmt->execute()) {
            header('Location: index.php?success=edit');
            exit();
        } else {
            $error_message = 'Gagal mengupdate layanan: ' . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Layanan - Admin</title>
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
                        <h2 class="mb-1">Edit Layanan</h2>
                        <p class="text-muted mb-0">Edit layanan</p>
                    </div>
                    <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
                </div>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>

                <div class="admin-card">
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Nama Layanan *</label>
                                <input type="text" class="form-control" name="nama_layanan" value="<?php echo htmlspecialchars($layanan['nama_layanan']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Slug (URL)</label>
                                <input type="text" class="form-control" name="slug" value="<?php echo htmlspecialchars($layanan['slug']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control" name="deskripsi" rows="3"><?php echo htmlspecialchars($layanan['deskripsi']); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Persyaratan</label>
                                <textarea class="form-control" name="persyaratan" rows="4"><?php echo htmlspecialchars($layanan['persyaratan']); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Prosedur</label>
                                <textarea class="form-control" name="prosedur" rows="4"><?php echo htmlspecialchars($layanan['prosedur']); ?></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Biaya</label>
                                    <input type="text" class="form-control" name="biaya" value="<?php echo htmlspecialchars($layanan['biaya']); ?>">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Estimasi Waktu</label>
                                    <input type="text" class="form-control" name="estimasi_waktu" value="<?php echo htmlspecialchars($layanan['estimasi_waktu']); ?>">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Kontak</label>
                                    <input type="text" class="form-control" name="kontak" value="<?php echo htmlspecialchars($layanan['kontak']); ?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Urutan</label>
                                    <input type="number" class="form-control" name="urutan" value="<?php echo $layanan['urutan']; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="aktif" <?php echo $layanan['status'] === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                                        <option value="nonaktif" <?php echo $layanan['status'] === 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                                        <option value="coming_soon" <?php echo $layanan['status'] === 'coming_soon' ? 'selected' : ''; ?>>Coming Soon</option>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="index.php" class="btn btn-secondary">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/../layout/footer.php'; ?>
    <script>
        if (document.getElementById('pageTitle')) {
            document.getElementById('pageTitle').textContent = 'Edit Layanan';
        }
    </script>
</body>
</html>

