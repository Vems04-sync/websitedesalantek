<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

requireLogin();
$currentUser = getCurrentUser();

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $nama = isset($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        
        if (empty($nama)) {
            $error_message = 'Nama lengkap harus diisi!';
        } else {
            $conn = getDBConnection();
            $stmt = $conn->prepare("UPDATE admin SET nama_lengkap = ?, email = ? WHERE id = ?");
            $stmt->bind_param("ssi", $nama, $email, $currentUser['id']);
            
            if ($stmt->execute()) {
                $_SESSION['admin_nama'] = $nama;
                $_SESSION['admin_email'] = $email;
                $success_message = 'Profil berhasil diperbarui!';
                $currentUser = getCurrentUser();
            } else {
                $error_message = 'Gagal memperbarui profil: ' . $stmt->error;
            }
            $stmt->close();
        }
    }
    
    if (isset($_POST['update_password'])) {
        $password_lama = isset($_POST['password_lama']) ? $_POST['password_lama'] : '';
        $password_baru = isset($_POST['password_baru']) ? $_POST['password_baru'] : '';
        $password_confirm = isset($_POST['password_confirm']) ? $_POST['password_confirm'] : '';
        
        if (empty($password_lama) || empty($password_baru) || empty($password_confirm)) {
            $error_message = 'Semua field password harus diisi!';
        } elseif ($password_baru !== $password_confirm) {
            $error_message = 'Password baru dan konfirmasi tidak cocok!';
        } elseif (strlen($password_baru) < 6) {
            $error_message = 'Password baru minimal 6 karakter!';
        } else {
            $conn = getDBConnection();
            $stmt = $conn->prepare("SELECT password FROM admin WHERE id = ?");
            $stmt->bind_param("i", $currentUser['id']);
            $stmt->execute();
            $result = $stmt->get_result();
            $admin = $result->fetch_assoc();
            $stmt->close();
            
            if (password_verify($password_lama, $admin['password'])) {
                $hash = password_hash($password_baru, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE admin SET password = ? WHERE id = ?");
                $stmt->bind_param("si", $hash, $currentUser['id']);
                
                if ($stmt->execute()) {
                    $success_message = 'Password berhasil diubah!';
                } else {
                    $error_message = 'Gagal mengubah password: ' . $stmt->error;
                }
                $stmt->close();
            } else {
                $error_message = 'Password lama tidak benar!';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php require_once __DIR__ . '/layout/sidebar.php'; ?>
        
        <div class="admin-content">
            <?php require_once __DIR__ . '/layout/header.php'; ?>
            
            <div class="content-wrapper">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="mb-1">Pengaturan</h2>
                        <p class="text-muted mb-0">Kelola pengaturan akun</p>
                    </div>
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

                <div class="row g-4">
                    <!-- Edit Profil -->
                    <div class="col-md-6">
                        <div class="admin-card">
                            <div class="card-header">
                                <h5 class="mb-0">Edit Profil</h5>
                            </div>
                            <div class="card-body">
                                <form method="post">
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($currentUser['username']); ?>" disabled>
                                        <small class="text-muted">Username tidak dapat diubah</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap *</label>
                                        <input type="text" class="form-control" name="nama_lengkap" value="<?php echo htmlspecialchars($currentUser['nama_lengkap']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($currentUser['email']); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Role</label>
                                        <input type="text" class="form-control" value="<?php echo ucfirst($currentUser['role']); ?>" disabled>
                                    </div>
                                    <button type="submit" name="update_profile" class="btn btn-primary">Simpan Perubahan</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Ubah Password -->
                    <div class="col-md-6">
                        <div class="admin-card">
                            <div class="card-header">
                                <h5 class="mb-0">Ubah Password</h5>
                            </div>
                            <div class="card-body">
                                <form method="post">
                                    <div class="mb-3">
                                        <label class="form-label">Password Lama *</label>
                                        <input type="password" class="form-control" name="password_lama" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password Baru *</label>
                                        <input type="password" class="form-control" name="password_baru" minlength="6" required>
                                        <small class="text-muted">Minimal 6 karakter</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Konfirmasi Password Baru *</label>
                                        <input type="password" class="form-control" name="password_confirm" minlength="6" required>
                                    </div>
                                    <button type="submit" name="update_password" class="btn btn-primary">Ubah Password</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/layout/footer.php'; ?>
    <script>
        if (document.getElementById('pageTitle')) {
            document.getElementById('pageTitle').textContent = 'Pengaturan';
        }
    </script>
</body>
</html>

