<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

requireLogin();
$currentUser = getCurrentUser();

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = isset($_POST['judul']) ? trim($_POST['judul']) : '';
    $gambar = isset($_POST['gambar']) ? trim($_POST['gambar']) : '';
    $deskripsi = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : '';
    $kategori = isset($_POST['kategori']) ? trim($_POST['kategori']) : '';
    $urutan = isset($_POST['urutan']) ? intval($_POST['urutan']) : 0;
    $status = isset($_POST['status']) ? $_POST['status'] : 'aktif';
    
    if (empty($judul) || empty($gambar)) {
        $error_message = 'Judul dan gambar harus diisi!';
    } else {
        $conn = getDBConnection();
        $stmt = $conn->prepare("INSERT INTO galeri (judul, gambar, deskripsi, kategori, urutan, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssis", $judul, $gambar, $deskripsi, $kategori, $urutan, $status);
        
        if ($stmt->execute()) {
            header('Location: index.php?success=tambah');
            exit();
        } else {
            $error_message = 'Gagal menambah foto: ' . $stmt->error;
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
    <title>Tambah Foto Galeri - Admin</title>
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
                        <h2 class="mb-1">Tambah Foto Galeri</h2>
                        <p class="text-muted mb-0">Tambah foto baru ke galeri</p>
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
                                <label class="form-label">Judul Foto *</label>
                                <input type="text" class="form-control" name="judul" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Gambar (Path/URL) *</label>
                                <input type="text" class="form-control" name="gambar" placeholder="assets/image/foto.jpg" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control" name="deskripsi" rows="3"></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kategori</label>
                                    <input type="text" class="form-control" name="kategori" placeholder="Contoh: Potensi Alam">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Urutan</label>
                                    <input type="number" class="form-control" name="urutan" value="0">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="aktif">Aktif</option>
                                        <option value="nonaktif">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan</button>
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
            document.getElementById('pageTitle').textContent = 'Tambah Foto Galeri';
        }
    </script>
</body>
</html>

