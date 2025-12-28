<?php
/**
 * Sidebar Admin
 * Layout sidebar untuk halaman admin
 */

if (!isset($currentUser)) {
    require_once __DIR__ . '/../config/auth.php';
    $currentUser = getCurrentUser();
}

// Deteksi halaman aktif dengan lebih akurat
$current_page = basename($_SERVER['PHP_SELF']);
$current_path = $_SERVER['REQUEST_URI'];
$script_name = $_SERVER['SCRIPT_NAME'];

// Hitung path relatif ke root admin berdasarkan SCRIPT_NAME
// Contoh: /admin/berita/index.php -> relative_path = ../
// Contoh: /admin/dashboard.php -> relative_path = (kosong)
$relative_path = '';

// Cek apakah file ada di subfolder admin
if (preg_match('#/admin/(.+?)/[^/]+\.php$#', $script_name, $matches)) {
    // Ada subfolder, hitung depth
    $subfolder = $matches[1];
    $depth = substr_count($subfolder, '/') + 1;
    $relative_path = str_repeat('../', $depth);
}

// Fungsi untuk cek apakah halaman aktif
function isActivePage($page_name, $current_page, $current_path) {
    // Exact match
    if ($current_page === $page_name) {
        return true;
    }
    // Check jika path mengandung nama halaman
    if (strpos($current_path, $page_name) !== false) {
        return true;
    }
    return false;
}
?>
<aside class="admin-sidebar">
    <div class="sidebar-header">
        <h4>Admin Panel</h4>
        <p class="text-muted small mb-0">Desa Lantek Barat</p>
    </div>
    
    <nav class="sidebar-nav">
        <ul class="nav-menu">
            <li>
                <a href="<?php echo $relative_path; ?>dashboard.php" class="nav-item <?php echo isActivePage('dashboard.php', $current_page, $current_path) ? 'active' : ''; ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <li class="nav-section">
                <span class="nav-section-title">Konten Website</span>
            </li>
            
            <li>
                <a href="<?php echo $relative_path; ?>edit_index.php" class="nav-item <?php echo isActivePage('edit_index.php', $current_page, $current_path) ? 'active' : ''; ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                    <span>Edit Halaman Home</span>
                </a>
            </li>
            
            <li>
                <a href="<?php echo $relative_path; ?>berita/index.php" class="nav-item <?php echo isActivePage('berita', $current_page, $current_path) ? 'active' : ''; ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                    <span>Kelola Berita</span>
                </a>
            </li>
            
            <li>
                <a href="<?php echo $relative_path; ?>galeri/index.php" class="nav-item <?php echo isActivePage('galeri', $current_page, $current_path) ? 'active' : ''; ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span>Kelola Galeri</span>
                </a>
            </li>
            
            <li>
                <a href="<?php echo $relative_path; ?>layanan/index.php" class="nav-item <?php echo isActivePage('layanan', $current_page, $current_path) ? 'active' : ''; ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                    </svg>
                    <span>Kelola Layanan</span>
                </a>
            </li>
            
            <li>
                <a href="<?php echo $relative_path; ?>profile/index.php" class="nav-item <?php echo isActivePage('profile', $current_page, $current_path) ? 'active' : ''; ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>Kelola Profil Desa</span>
                </a>
            </li>
            
            <li>
                <a href="<?php echo $relative_path; ?>infografis/index.php" class="nav-item <?php echo isActivePage('infografis', $current_page, $current_path) ? 'active' : ''; ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="20" x2="18" y2="10"></line>
                        <line x1="12" y1="20" x2="12" y2="4"></line>
                        <line x1="6" y1="20" x2="6" y2="14"></line>
                    </svg>
                    <span>Kelola Infografis</span>
                </a>
            </li>
            
            <li class="nav-section">
                <span class="nav-section-title">Pengaturan</span>
            </li>
            
            <li>
                <a href="<?php echo $relative_path; ?>settings.php" class="nav-item <?php echo isActivePage('settings.php', $current_page, $current_path) ? 'active' : ''; ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M12 1v6m0 6v6m9-9h-6m-6 0H3"></path>
                    </svg>
                    <span>Pengaturan</span>
                </a>
            </li>
            
            <li>
                <a href="<?php echo $relative_path; ?>logout.php" class="nav-item text-danger">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </nav>
    
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                <?php echo strtoupper(substr($currentUser['nama_lengkap'], 0, 1)); ?>
            </div>
            <div class="user-details">
                <div class="user-name"><?php echo htmlspecialchars($currentUser['nama_lengkap']); ?></div>
                <div class="user-role"><?php echo ucfirst($currentUser['role']); ?></div>
            </div>
        </div>
    </div>
</aside>

