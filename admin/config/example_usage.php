<?php
/**
 * Contoh Penggunaan Database
 * File ini menunjukkan cara menggunakan fungsi-fungsi database
 */

require_once __DIR__ . '/database.php';

// ============================================
// CONTOH: Mengambil Data Berita
// ============================================

// Mengambil semua berita yang dipublish
$berita = fetchAll("SELECT * FROM berita WHERE status = 'publish' ORDER BY tanggal DESC LIMIT 10");

foreach ($berita as $item) {
    echo "Judul: " . $item['judul'] . "<br>";
    echo "Tanggal: " . $item['tanggal'] . "<br><br>";
}

// Mengambil satu berita berdasarkan ID
$berita_detail = fetchOne("SELECT * FROM berita WHERE id = 1");
if ($berita_detail) {
    echo "Judul: " . $berita_detail['judul'] . "<br>";
    echo "Konten: " . $berita_detail['konten'] . "<br>";
}

// ============================================
// CONTOH: Mengambil Data Galeri
// ============================================

$galeri = fetchAll("SELECT * FROM galeri WHERE status = 'aktif' ORDER BY urutan ASC");

foreach ($galeri as $foto) {
    echo "<img src='../" . $foto['gambar'] . "' alt='" . $foto['judul'] . "'>";
    echo "<h4>" . $foto['judul'] . "</h4>";
}

// ============================================
// CONTOH: Mengambil Data Penduduk
// ============================================

$penduduk = fetchOne("SELECT * FROM infografis_penduduk WHERE tahun = 2024");
if ($penduduk) {
    echo "Total Penduduk: " . number_format($penduduk['total_penduduk']) . "<br>";
    echo "Laki-laki: " . number_format($penduduk['laki_laki']) . "<br>";
    echo "Perempuan: " . number_format($penduduk['perempuan']) . "<br>";
}

// Mengambil detail distribusi penduduk
$penduduk_detail = fetchAll("SELECT * FROM infografis_penduduk_detail WHERE tahun = 2024 ORDER BY urutan ASC");

// ============================================
// CONTOH: Mengambil Data Profile Desa
// ============================================

// Mengambil Visi
$visi = fetchOne("SELECT * FROM profile_desa WHERE kategori = 'visi' AND status = 'aktif'");
if ($visi) {
    echo "<h3>Visi Desa</h3>";
    echo "<p>" . $visi['konten'] . "</p>";
}

// Mengambil Misi
$misi = fetchAll("SELECT * FROM profile_desa WHERE kategori = 'misi' AND status = 'aktif' ORDER BY urutan ASC");
echo "<h3>Misi Desa</h3>";
echo "<ol>";
foreach ($misi as $item) {
    echo "<li>" . $item['konten'] . "</li>";
}
echo "</ol>";

// Mengambil Sejarah
$sejarah = fetchOne("SELECT * FROM profile_desa WHERE kategori = 'sejarah' AND status = 'aktif'");
if ($sejarah) {
    echo "<h3>Sejarah Desa</h3>";
    echo "<p>" . nl2br($sejarah['konten']) . "</p>";
}

// Mengambil Data Geografis
$geografis = fetchOne("SELECT * FROM profile_desa_geografis LIMIT 1");
if ($geografis) {
    echo "<h3>Data Geografis</h3>";
    echo "Luas Wilayah: " . $geografis['luas_wilayah'] . "<br>";
    echo "Jumlah Penduduk: " . $geografis['jumlah_penduduk'] . "<br>";
}

// Mengambil Sambutan Kepala Desa
$sambutan = fetchOne("SELECT * FROM sambutan_kepala_desa WHERE status = 'aktif' LIMIT 1");
if ($sambutan) {
    echo "<h3>Sambutan Kepala Desa</h3>";
    echo "<p>" . nl2br($sambutan['sambutan']) . "</p>";
    echo "<p><strong>" . $sambutan['nama_kepala_desa'] . "</strong></p>";
}

// ============================================
// CONTOH: Insert Data Baru
// ============================================

// Insert Berita Baru
$judul = escapeString("Judul Berita Baru");
$excerpt = escapeString("Ini adalah excerpt berita baru");
$konten = escapeString("Ini adalah konten lengkap berita baru");
$gambar = escapeString("assets/image/berita-baru.jpg");
$tanggal = date('Y-m-d');
$penulis = escapeString("Admin");

$query = "INSERT INTO berita (judul, excerpt, konten, gambar, tanggal, penulis, status) 
          VALUES ('$judul', '$excerpt', '$konten', '$gambar', '$tanggal', '$penulis', 'publish')";

if (executeQuery($query)) {
    echo "Berita berhasil ditambahkan!";
} else {
    echo "Error: " . getDBConnection()->error;
}

// ============================================
// CONTOH: Update Data
// ============================================

$id = 1;
$judul_baru = escapeString("Judul Berita yang Diupdate");

$query = "UPDATE berita SET judul = '$judul_baru' WHERE id = $id";

if (executeQuery($query)) {
    echo "Berita berhasil diupdate!";
} else {
    echo "Error: " . getDBConnection()->error;
}

// ============================================
// CONTOH: Delete Data
// ============================================

$id = 1;
$query = "DELETE FROM berita WHERE id = $id";

if (executeQuery($query)) {
    echo "Berita berhasil dihapus!";
} else {
    echo "Error: " . getDBConnection()->error;
}

// ============================================
// CONTOH: Menggunakan Prepared Statement (Lebih Aman)
// ============================================

$conn = getDBConnection();

// Insert dengan prepared statement
$stmt = $conn->prepare("INSERT INTO berita (judul, excerpt, gambar, tanggal, penulis, status) VALUES (?, ?, ?, ?, ?, ?)");
$judul = "Judul Berita";
$excerpt = "Excerpt berita";
$gambar = "assets/image/berita.jpg";
$tanggal = date('Y-m-d');
$penulis = "Admin";
$status = "publish";

$stmt->bind_param("ssssss", $judul, $excerpt, $gambar, $tanggal, $penulis, $status);

if ($stmt->execute()) {
    echo "Berita berhasil ditambahkan dengan prepared statement!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();

// ============================================
// CONTOH: Mengambil Data dengan Filter
// ============================================

// Berita terbaru (3 terakhir)
$berita_terbaru = fetchAll("SELECT * FROM berita WHERE status = 'publish' ORDER BY tanggal DESC LIMIT 3");

// Galeri berdasarkan kategori
$galeri_budaya = fetchAll("SELECT * FROM galeri WHERE kategori = 'Budaya' AND status = 'aktif'");

// Berita berdasarkan bulan
$bulan_ini = date('Y-m');
$berita_bulan_ini = fetchAll("SELECT * FROM berita WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan_ini' AND status = 'publish'");

// ============================================
// CONTOH: Menghitung Jumlah Data
// ============================================

$total_berita = fetchOne("SELECT COUNT(*) as total FROM berita WHERE status = 'publish'");
echo "Total Berita: " . $total_berita['total'];

$total_galeri = fetchOne("SELECT COUNT(*) as total FROM galeri WHERE status = 'aktif'");
echo "Total Galeri: " . $total_galeri['total'];

