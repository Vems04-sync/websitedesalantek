<?php
/**
 * Header Admin
 * Header untuk halaman admin dengan sidebar
 */
?>
<header class="admin-header">
    <div class="header-content">
        <button class="sidebar-toggle" id="sidebarToggle">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>
        <div class="header-title">
            <h5 class="mb-0" id="pageTitle">Dashboard</h5>
        </div>
        <div class="header-actions">
            <?php
            // Hitung path relatif untuk link ke website
            $script_name = $_SERVER['SCRIPT_NAME'];
            $relative_to_root = '';
            if (preg_match('#/admin/(.+?)/[^/]+\.php$#', $script_name, $matches)) {
                $subfolder = $matches[1];
                $depth = substr_count($subfolder, '/') + 1;
                $relative_to_root = str_repeat('../', $depth + 1); // +1 untuk keluar dari folder admin
            } else {
                $relative_to_root = '../';
            }
            ?>
            <a href="<?php echo $relative_to_root; ?>index.php" target="_blank" class="btn btn-sm btn-outline-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                    <polyline points="15 3 21 3 21 9"></polyline>
                    <line x1="10" y1="14" x2="21" y2="3"></line>
                </svg>
                Lihat Website
            </a>
        </div>
    </div>
</header>

