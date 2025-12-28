<?php
// Halaman Login Admin
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

// Jika sudah login, redirect ke dashboard
requireGuest();

$error_message = '';
$success_message = '';

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    // Validasi input
    if (empty($username) || empty($password)) {
        $error_message = 'Username dan password harus diisi!';
    } else {
        try {
            // Menggunakan prepared statement untuk keamanan
            $conn = getDBConnection();
            
            // Cek koneksi database
            if (!$conn) {
                $error_message = 'Koneksi database gagal. Silakan hubungi administrator.';
            } else {
                // Query untuk mencari admin berdasarkan username
                $stmt = $conn->prepare("SELECT id, username, password, nama_lengkap, email, role FROM admin WHERE username = ? LIMIT 1");
                
                if ($stmt) {
                    $stmt->bind_param("s", $username);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $admin = $result->fetch_assoc();
                    $stmt->close();
                    
                    if ($admin) {
                        // Verifikasi password menggunakan password_verify
                        if (password_verify($password, $admin['password'])) {
                            // Login berhasil
                            loginUser($admin);
                            
                            // Redirect ke dashboard
                            header('Location: dashboard.php');
                            exit();
                        } else {
                            // Password tidak cocok
                            $error_message = 'Username atau password salah!';
                        }
                    } else {
                        // Username tidak ditemukan
                        $error_message = 'Username atau password salah!';
                    }
                } else {
                    // Error prepare statement
                    $error_message = 'Terjadi kesalahan sistem: ' . $conn->error;
                }
            }
        } catch (Exception $e) {
            $error_message = 'Terjadi kesalahan: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Desa Lantek Barat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="asset/css/style.css">
</head>

<body class="admin-login-body">
    <div class="admin-login-wrapper d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4">
                    <div class="admin-login-card card shadow-lg border-0 rounded-4">
                        <div class="card-body p-4 p-md-5">
                            <h3 class="admin-login-title mb-3 text-center">Login Admin</h3>
                            <p class="admin-login-subtitle text-center mb-4">
                                Masuk untuk mengelola konten dan data Website Desa Lantek Barat.
                            </p>
                            
                            <?php if ($error_message): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong>Error!</strong> <?php echo htmlspecialchars($error_message); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($success_message): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <strong>Sukses!</strong> <?php echo htmlspecialchars($success_message); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>
                            
                            <form method="post" action="" autocomplete="off">
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username" name="username"
                                        placeholder="Masukkan username" autocomplete="off" required
                                        value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password"
                                        placeholder="Masukkan password" autocomplete="new-password" required>
                                </div>
                                <div class="d-grid gap-2 mt-4">
                                    <button type="submit" class="btn btn-primary rounded-pill">
                                        Masuk
                                    </button>
                                    <a href="../layanan.php" class="btn btn-outline-secondary rounded-pill">
                                        Kembali ke Layanan
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="../assets/js/script.js"></script>
</body>

</html>


