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
    $stmt = $conn->prepare("DELETE FROM layanan WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $success_message = 'Layanan berhasil dihapus!';
    } else {
        $error_message = 'Gagal menghapus layanan: ' . $stmt->error;
    }
    $stmt->close();
}

$layanan = fetchAll("SELECT * FROM layanan ORDER BY urutan ASC, created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Layanan - Admin</title>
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
                        <h2 class="mb-1">Kelola Layanan</h2>
                        <p class="text-muted mb-0">Kelola layanan publik desa</p>
                    </div>
                    <a href="tambah.php" class="btn btn-primary">+ Tambah Layanan</a>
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
                        <h5 class="mb-0">Daftar Layanan</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($layanan)): ?>
                            <div class="text-center py-5">
                                <p class="text-muted">Belum ada layanan. <a href="tambah.php">Tambah layanan pertama</a></p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Layanan</th>
                                            <th>Slug</th>
                                            <th>Status</th>
                                            <th>Urutan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($layanan as $index => $item): ?>
                                            <tr>
                                                <td><?php echo $index + 1; ?></td>
                                                <td><strong><?php echo htmlspecialchars($item['nama_layanan']); ?></strong></td>
                                                <td><code><?php echo htmlspecialchars($item['slug']); ?></code></td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo $item['status'] === 'aktif' ? 'success' : 
                                                            ($item['status'] === 'coming_soon' ? 'warning' : 'secondary'); 
                                                    ?>">
                                                        <?php echo ucfirst(str_replace('_', ' ', $item['status'])); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo $item['urutan']; ?></td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="edit.php?id=<?php echo $item['id']; ?>" class="btn btn-outline-primary">Edit</a>
                                                        <a href="?hapus=1&id=<?php echo $item['id']; ?>" 
                                                           class="btn btn-outline-danger" 
                                                           onclick="return confirm('Yakin ingin menghapus layanan ini?')">Hapus</a>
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
            document.getElementById('pageTitle').textContent = 'Kelola Layanan';
        }
    </script>
</body>
</html>

