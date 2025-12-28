<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

requireLogin();
$currentUser = getCurrentUser();

$error_message = '';
$success_message = '';

if (isset($_GET['hapus']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM galeri WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $success_message = 'Foto berhasil dihapus!';
    } else {
        $error_message = 'Gagal menghapus foto: ' . $stmt->error;
    }
    $stmt->close();
}

$galeri = fetchAll("SELECT * FROM galeri ORDER BY urutan ASC, created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri - Admin</title>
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
                        <h2 class="mb-1">Kelola Galeri</h2>
                        <p class="text-muted mb-0">Kelola foto galeri desa</p>
                    </div>
                    <a href="tambah.php" class="btn btn-primary">+ Tambah Foto</a>
                </div>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong>Error!</strong> <?php echo htmlspecialchars($error_message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($success_message): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <strong>Sukses!</strong> <?php echo htmlspecialchars($success_message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="admin-card">
                    <div class="card-header">
                        <h5 class="mb-0">Daftar Foto Galeri</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($galeri)): ?>
                            <div class="text-center py-5">
                                <p class="text-muted">Belum ada foto. <a href="tambah.php">Tambah foto pertama</a></p>
                            </div>
                        <?php else: ?>
                            <div class="row g-3">
                                <?php foreach ($galeri as $item): ?>
                                    <div class="col-md-4 col-sm-6">
                                        <div class="card">
                                            <img src="../../<?php echo htmlspecialchars($item['gambar']); ?>" 
                                                 class="card-img-top" 
                                                 style="height: 200px; object-fit: cover;"
                                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'100\' height=\'100\'%3E%3Crect width=\'100\' height=\'100\' fill=\'%23ddd\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' fill=\'%23999\'%3EGambar%3C/text%3E%3C/svg%3E'">
                                            <div class="card-body">
                                                <h6 class="card-title"><?php echo htmlspecialchars($item['judul']); ?></h6>
                                                <p class="card-text small text-muted">
                                                    Kategori: <?php echo htmlspecialchars($item['kategori']); ?><br>
                                                    Urutan: <?php echo $item['urutan']; ?>
                                                </p>
                                                <div class="btn-group btn-group-sm w-100">
                                                    <a href="edit.php?id=<?php echo $item['id']; ?>" class="btn btn-outline-primary">Edit</a>
                                                    <a href="?hapus=1&id=<?php echo $item['id']; ?>" 
                                                       class="btn btn-outline-danger" 
                                                       onclick="return confirm('Yakin ingin menghapus foto ini?')">Hapus</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/../layout/footer.php'; ?>
    <script>
        if (document.getElementById('pageTitle')) {
            document.getElementById('pageTitle').textContent = 'Kelola Galeri';
        }
    </script>
</body>
</html>

