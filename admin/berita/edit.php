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

$berita = fetchOne("SELECT * FROM berita WHERE id = $id");

if (!$berita) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = isset($_POST['judul']) ? trim($_POST['judul']) : '';
    $excerpt = isset($_POST['excerpt']) ? trim($_POST['excerpt']) : '';
    $konten = isset($_POST['konten']) ? trim($_POST['konten']) : '';
    $gambar = isset($_POST['gambar']) ? trim($_POST['gambar']) : '';
    $tanggal = isset($_POST['tanggal']) ? trim($_POST['tanggal']) : '';
    $penulis = isset($_POST['penulis']) ? trim($_POST['penulis']) : '';
    $status = isset($_POST['status']) ? $_POST['status'] : 'draft';
    
    if (empty($judul) || empty($konten)) {
        $error_message = 'Judul dan konten harus diisi!';
    } else {
        $conn = getDBConnection();
        $stmt = $conn->prepare("UPDATE berita SET judul = ?, excerpt = ?, konten = ?, gambar = ?, tanggal = ?, penulis = ?, status = ? WHERE id = ?");
        $stmt->bind_param("sssssssi", $judul, $excerpt, $konten, $gambar, $tanggal, $penulis, $status, $id);
        
        if ($stmt->execute()) {
            header('Location: index.php?success=edit');
            exit();
        } else {
            $error_message = 'Gagal mengupdate berita: ' . $stmt->error;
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
    <title>Edit Berita - Admin</title>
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
                        <h2 class="mb-1">Edit Berita</h2>
                        <p class="text-muted mb-0">Edit berita yang sudah ada</p>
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
                                <input type="text" class="form-control" name="judul" value="<?php echo htmlspecialchars($berita['judul']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Excerpt (Ringkasan)</label>
                                <textarea class="form-control" name="excerpt" rows="3"><?php echo htmlspecialchars($berita['excerpt']); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Konten Lengkap *</label>
                                <textarea class="form-control" name="konten" rows="10" required><?php echo htmlspecialchars($berita['konten']); ?></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Gambar (Path/URL)</label>
                                    <input type="text" class="form-control" name="gambar" value="<?php echo htmlspecialchars($berita['gambar']); ?>">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" class="form-control" name="tanggal" value="<?php echo $berita['tanggal']; ?>">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="draft" <?php echo $berita['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                                        <option value="publish" <?php echo $berita['status'] === 'publish' ? 'selected' : ''; ?>>Publish</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Penulis</label>
                                <input type="text" class="form-control" name="penulis" value="<?php echo htmlspecialchars($berita['penulis']); ?>">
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
            document.getElementById('pageTitle').textContent = 'Edit Berita';
        }
    </script>
</body>
</html>

