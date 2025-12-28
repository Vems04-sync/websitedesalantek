<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

requireLogin();
$currentUser = getCurrentUser();

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = isset($_POST['judul']) ? trim($_POST['judul']) : '';
    $excerpt = isset($_POST['excerpt']) ? trim($_POST['excerpt']) : '';
    $konten = isset($_POST['konten']) ? trim($_POST['konten']) : '';
    $gambar = isset($_POST['gambar']) ? trim($_POST['gambar']) : '';
    $tanggal = isset($_POST['tanggal']) ? trim($_POST['tanggal']) : date('Y-m-d');
    $penulis = isset($_POST['penulis']) ? trim($_POST['penulis']) : $currentUser['nama_lengkap'];
    $status = isset($_POST['status']) ? $_POST['status'] : 'draft';
    
    if (empty($judul) || empty($konten)) {
        $error_message = 'Judul dan konten harus diisi!';
    } else {
        $conn = getDBConnection();
        $stmt = $conn->prepare("INSERT INTO berita (judul, excerpt, konten, gambar, tanggal, penulis, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $judul, $excerpt, $konten, $gambar, $tanggal, $penulis, $status);
        
        if ($stmt->execute()) {
            header('Location: index.php?success=tambah');
            exit();
        } else {
            $error_message = 'Gagal menambah berita: ' . $stmt->error;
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
    <title>Tambah Berita - Admin</title>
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
                        <h2 class="mb-1">Tambah Berita</h2>
                        <p class="text-muted mb-0">Tambah berita baru</p>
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
                                <label class="form-label">Judul Berita *</label>
                                <input type="text" class="form-control" name="judul" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Excerpt (Ringkasan)</label>
                                <textarea class="form-control" name="excerpt" rows="3"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Konten Lengkap *</label>
                                <textarea class="form-control" name="konten" rows="10" required></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Gambar (Path/URL)</label>
                                    <input type="text" class="form-control" name="gambar" placeholder="assets/image/berita.jpg">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" class="form-control" name="tanggal" value="<?php echo date('Y-m-d'); ?>">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="draft">Draft</option>
                                        <option value="publish">Publish</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Penulis</label>
                                <input type="text" class="form-control" name="penulis" value="<?php echo htmlspecialchars($currentUser['nama_lengkap']); ?>">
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
            document.getElementById('pageTitle').textContent = 'Tambah Berita';
        }
    </script>
</body>
</html>

