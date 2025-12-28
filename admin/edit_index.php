<?php
/**
 * Edit Halaman Index
 * Halaman untuk mengedit konten halaman home/index.php
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

// Cek apakah sudah login
requireLogin();

$currentUser = getCurrentUser();
$error_message = '';
$success_message = '';

// Ambil data konten index
$conn = getDBConnection();

// Ambil sambutan kepala desa
$sambutan = fetchOne("SELECT * FROM sambutan_kepala_desa WHERE status = 'aktif' LIMIT 1");

// Ambil konten hero section
$hero = fetchOne("SELECT * FROM konten_home WHERE section = 'hero' AND status = 'aktif' LIMIT 1");

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_sambutan'])) {
        $nama_kepala_desa = isset($_POST['nama_kepala_desa']) ? trim($_POST['nama_kepala_desa']) : '';
        $sambutan_text = isset($_POST['sambutan']) ? trim($_POST['sambutan']) : '';
        $foto = isset($_POST['foto']) ? trim($_POST['foto']) : '';
        
        if (empty($nama_kepala_desa) || empty($sambutan_text)) {
            $error_message = 'Nama kepala desa dan sambutan harus diisi!';
        } else {
            try {
                if ($sambutan) {
                    // Update existing
                    $stmt = $conn->prepare("UPDATE sambutan_kepala_desa SET nama_kepala_desa = ?, sambutan = ?, foto = ? WHERE id = ?");
                    $stmt->bind_param("sssi", $nama_kepala_desa, $sambutan_text, $foto, $sambutan['id']);
                } else {
                    // Insert new
                    $stmt = $conn->prepare("INSERT INTO sambutan_kepala_desa (nama_kepala_desa, sambutan, foto, status) VALUES (?, ?, ?, 'aktif')");
                    $stmt->bind_param("sss", $nama_kepala_desa, $sambutan_text, $foto);
                }
                
                if ($stmt->execute()) {
                    $success_message = 'Sambutan kepala desa berhasil diperbarui!';
                    // Reload data
                    $sambutan = fetchOne("SELECT * FROM sambutan_kepala_desa WHERE status = 'aktif' LIMIT 1");
                } else {
                    $error_message = 'Gagal memperbarui sambutan: ' . $stmt->error;
                }
                $stmt->close();
            } catch (Exception $e) {
                $error_message = 'Terjadi kesalahan: ' . $e->getMessage();
            }
        }
    }
    
    if (isset($_POST['update_hero'])) {
        $hero_tagline = isset($_POST['hero_tagline']) ? trim($_POST['hero_tagline']) : '';
        $hero_title = isset($_POST['hero_title']) ? trim($_POST['hero_title']) : '';
        $hero_description = isset($_POST['hero_description']) ? trim($_POST['hero_description']) : '';
        $hero_button_text = isset($_POST['hero_button_text']) ? trim($_POST['hero_button_text']) : '';
        $hero_button_link = isset($_POST['hero_button_link']) ? trim($_POST['hero_button_link']) : '';
        
        if (empty($hero_tagline) || empty($hero_title) || empty($hero_description)) {
            $error_message = 'Tagline, judul, dan deskripsi hero section harus diisi!';
        } else {
            try {
                if ($hero) {
                    // Update existing
                    $stmt = $conn->prepare("UPDATE konten_home SET tagline = ?, judul = ?, deskripsi = ?, tombol_text = ?, tombol_link = ? WHERE id = ?");
                    $stmt->bind_param("sssssi", $hero_tagline, $hero_title, $hero_description, $hero_button_text, $hero_button_link, $hero['id']);
                } else {
                    // Insert new
                    $stmt = $conn->prepare("INSERT INTO konten_home (section, tagline, judul, deskripsi, tombol_text, tombol_link, status) VALUES ('hero', ?, ?, ?, ?, ?, 'aktif')");
                    $stmt->bind_param("sssss", $hero_tagline, $hero_title, $hero_description, $hero_button_text, $hero_button_link);
                }
                
                if ($stmt->execute()) {
                    $success_message = 'Hero section berhasil diperbarui!';
                    // Reload data
                    $hero = fetchOne("SELECT * FROM konten_home WHERE section = 'hero' AND status = 'aktif' LIMIT 1");
                } else {
                    $error_message = 'Gagal memperbarui hero section: ' . $stmt->error;
                }
                $stmt->close();
            } catch (Exception $e) {
                $error_message = 'Terjadi kesalahan: ' . $e->getMessage();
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
    <title>Edit Halaman Home - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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
                        <h2 class="mb-1">Edit Halaman Home</h2>
                        <p class="text-muted mb-0">Edit konten yang ditampilkan di halaman utama website</p>
                    </div>
                    <a href="../index.php" target="_blank" class="btn btn-outline-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                            <polyline points="15 3 21 3 21 9"></polyline>
                            <line x1="10" y1="14" x2="21" y2="3"></line>
                        </svg>
                        Preview
                    </a>
                </div>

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

                <!-- Edit Hero Section -->
                <div class="admin-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Hero Section (Bagian Atas)</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" action="">
                            <div class="mb-3">
                                <label for="hero_tagline" class="form-label">Tagline</label>
                                <input type="text" class="form-control" id="hero_tagline" name="hero_tagline" 
                                    value="<?php echo htmlspecialchars($hero['tagline'] ?? 'Selamat Datang'); ?>" 
                                    placeholder="Contoh: Selamat Datang" required>
                            </div>
                            <div class="mb-3">
                                <label for="hero_title" class="form-label">Judul Utama</label>
                                <input type="text" class="form-control" id="hero_title" name="hero_title" 
                                    value="<?php echo htmlspecialchars($hero['judul'] ?? 'Website Resmi Desa Lantek Barat'); ?>" 
                                    placeholder="Judul utama" required>
                            </div>
                            <div class="mb-3">
                                <label for="hero_description" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="hero_description" name="hero_description" rows="3"
                                    placeholder="Deskripsi singkat" required><?php echo htmlspecialchars($hero['deskripsi'] ?? 'Jelajahi informasi terkini mengenai profil desa, layanan publik, kegiatan warga, serta potensi unggulan yang kami banggakan bersama.'); ?></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="hero_button_text" class="form-label">Teks Tombol</label>
                                    <input type="text" class="form-control" id="hero_button_text" name="hero_button_text" 
                                        value="<?php echo htmlspecialchars($hero['tombol_text'] ?? 'Kenal Lebih Dekat'); ?>" 
                                        placeholder="Contoh: Kenal Lebih Dekat">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="hero_button_link" class="form-label">Link Tombol</label>
                                    <input type="text" class="form-control" id="hero_button_link" name="hero_button_link" 
                                        value="<?php echo htmlspecialchars($hero['tombol_link'] ?? 'profile_desa.php'); ?>" 
                                        placeholder="Contoh: profile_desa.php">
                                </div>
                            </div>
                            <button type="submit" name="update_hero" class="btn btn-primary">Simpan Perubahan</button>
                        </form>
                    </div>
                </div>

                <!-- Edit Sambutan Kepala Desa -->
                <div class="admin-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Sambutan Kepala Desa</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" action="">
                            <div class="mb-3">
                                <label for="nama_kepala_desa" class="form-label">Nama Kepala Desa</label>
                                <input type="text" class="form-control" id="nama_kepala_desa" name="nama_kepala_desa" 
                                    value="<?php echo htmlspecialchars($sambutan['nama_kepala_desa'] ?? ''); ?>" 
                                    placeholder="Masukkan nama kepala desa" required>
                            </div>
                            <div class="mb-3">
                                <label for="foto" class="form-label">Foto (URL atau Path)</label>
                                <input type="text" class="form-control" id="foto" name="foto" 
                                    value="<?php echo htmlspecialchars($sambutan['foto'] ?? ''); ?>" 
                                    placeholder="assets/image/foto-kepala-desa.jpg">
                                <div class="form-text">Masukkan path relatif dari root website</div>
                            </div>
                            <div class="mb-3">
                                <label for="sambutan" class="form-label">Isi Sambutan</label>
                                <textarea class="form-control" id="sambutan" name="sambutan" rows="10" 
                                    placeholder="Masukkan sambutan kepala desa" required><?php echo htmlspecialchars($sambutan['sambutan'] ?? ''); ?></textarea>
                                <div class="form-text">Gunakan Enter untuk membuat baris baru</div>
                            </div>
                            <button type="submit" name="update_sambutan" class="btn btn-primary">Simpan Perubahan</button>
                        </form>
                    </div>
                </div>

                <!-- Info -->
                <div class="alert alert-info">
                    <strong>Catatan:</strong> Perubahan yang disimpan akan langsung terlihat di halaman utama website. 
                    Pastikan untuk memeriksa hasilnya dengan mengklik tombol "Preview" di atas.
                </div>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/layout/footer.php'; ?>
    <script>
        // Update page title
        if (document.getElementById('pageTitle')) {
            document.getElementById('pageTitle').textContent = 'Edit Halaman Home';
        }
    </script>
</body>

</html>

