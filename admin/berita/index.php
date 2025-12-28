<?php
/**
 * Kelola Berita
 * Halaman untuk mengelola berita desa
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

requireLogin();
$currentUser = getCurrentUser();

$error_message = '';
$success_message = '';

// Proses hapus
if (isset($_GET['hapus']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM berita WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $success_message = 'Berita berhasil dihapus!';
    } else {
        $error_message = 'Gagal menghapus berita: ' . $stmt->error;
    }
    $stmt->close();
}

// Ambil semua berita
$berita = fetchAll("SELECT * FROM berita ORDER BY tanggal DESC, created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita - Admin</title>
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
                        <h2 class="mb-1">Kelola Berita</h2>
                        <p class="text-muted mb-0">Kelola berita dan informasi desa</p>
                    </div>
                    <a href="tambah.php" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        Tambah Berita
                    </a>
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
                        <h5 class="mb-0">Daftar Berita</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($berita)): ?>
                            <div class="text-center py-5">
                                <p class="text-muted">Belum ada berita. <a href="tambah.php">Tambah berita pertama</a></p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Judul</th>
                                            <th>Tanggal</th>
                                            <th>Penulis</th>
                                            <th>Status</th>
                                            <th>Views</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($berita as $index => $item): ?>
                                            <tr>
                                                <td><?php echo $index + 1; ?></td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($item['judul']); ?></strong>
                                                    <?php if ($item['gambar']): ?>
                                                        <br><small class="text-muted">📷 Ada gambar</small>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo date('d/m/Y', strtotime($item['tanggal'])); ?></td>
                                                <td><?php echo htmlspecialchars($item['penulis']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $item['status'] === 'publish' ? 'success' : 'secondary'; ?>">
                                                        <?php echo ucfirst($item['status']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo number_format($item['views']); ?></td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="edit.php?id=<?php echo $item['id']; ?>" class="btn btn-outline-primary">Edit</a>
                                                        <a href="?hapus=1&id=<?php echo $item['id']; ?>" 
                                                           class="btn btn-outline-danger" 
                                                           onclick="return confirm('Yakin ingin menghapus berita ini?')">Hapus</a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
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
            document.getElementById('pageTitle').textContent = 'Kelola Berita';
        }
    </script>
</body>
</html>

