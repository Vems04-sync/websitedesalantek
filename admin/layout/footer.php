<?php
/**
 * Footer Admin
 * Footer untuk halaman admin dengan script
 */

// Hitung path relatif untuk script berdasarkan SCRIPT_NAME
$script_name = $_SERVER['SCRIPT_NAME'];
$relative_path = '';

// Cek apakah file ada di subfolder admin
if (preg_match('#/admin/(.+?)/[^/]+\.php$#', $script_name, $matches)) {
    // Ada subfolder, hitung depth
    $subfolder = $matches[1];
    $depth = substr_count($subfolder, '/') + 1;
    $relative_path = str_repeat('../', $depth);
}
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
<script src="<?php echo $relative_path; ?>assets/js/admin.js"></script>
