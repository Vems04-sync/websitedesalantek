-- ============================================
-- Database Schema untuk Website Desa Lantek Barat
-- ============================================
-- Database: desa_lantek_barat
-- Created: 2024
-- ============================================

-- Membuat database
CREATE DATABASE IF NOT EXISTS desa_lantek_barat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE desa_lantek_barat;

-- ============================================
-- Table: admin
-- Menyimpan data admin untuk login
-- ============================================
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('super_admin', 'admin') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: berita
-- Menyimpan data berita desa
-- ============================================
CREATE TABLE IF NOT EXISTS berita (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    excerpt TEXT,
    konten TEXT,
    gambar VARCHAR(255),
    tanggal DATE NOT NULL,
    penulis VARCHAR(100),
    status ENUM('draft', 'publish') DEFAULT 'publish',
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tanggal (tanggal),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: galeri
-- Menyimpan data galeri foto
-- ============================================
CREATE TABLE IF NOT EXISTS galeri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    gambar VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    kategori VARCHAR(50),
    urutan INT DEFAULT 0,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_kategori (kategori),
    INDEX idx_status (status),
    INDEX idx_urutan (urutan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: infografis_penduduk
-- Menyimpan data demografi penduduk
-- ============================================
CREATE TABLE IF NOT EXISTS infografis_penduduk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    total_penduduk INT NOT NULL DEFAULT 0,
    laki_laki INT NOT NULL DEFAULT 0,
    perempuan INT NOT NULL DEFAULT 0,
    kepala_keluarga INT NOT NULL DEFAULT 0,
    tahun INT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_tahun (tahun)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: infografis_penduduk_detail
-- Menyimpan detail distribusi penduduk berdasarkan umur
-- ============================================
CREATE TABLE IF NOT EXISTS infografis_penduduk_detail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kelompok_umur VARCHAR(50) NOT NULL,
    laki_laki INT NOT NULL DEFAULT 0,
    perempuan INT NOT NULL DEFAULT 0,
    tahun INT NOT NULL,
    urutan INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tahun (tahun),
    INDEX idx_urutan (urutan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: infografis_apb
-- Menyimpan data APB Desa (Anggaran Pendapatan dan Belanja Desa)
-- ============================================
CREATE TABLE IF NOT EXISTS infografis_apb (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tahun INT NOT NULL,
    total_pendapatan DECIMAL(15,2) NOT NULL DEFAULT 0,
    total_belanja DECIMAL(15,2) NOT NULL DEFAULT 0,
    saldo_awal DECIMAL(15,2) DEFAULT 0,
    saldo_akhir DECIMAL(15,2) DEFAULT 0,
    status ENUM('draft', 'publish') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_tahun (tahun),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: infografis_apb_detail
-- Menyimpan detail APB Desa (pendapatan dan belanja per kategori)
-- ============================================
CREATE TABLE IF NOT EXISTS infografis_apb_detail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    apb_id INT NOT NULL,
    jenis ENUM('pendapatan', 'belanja') NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    sub_kategori VARCHAR(100),
    jumlah DECIMAL(15,2) NOT NULL DEFAULT 0,
    urutan INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (apb_id) REFERENCES infografis_apb(id) ON DELETE CASCADE,
    INDEX idx_apb_id (apb_id),
    INDEX idx_jenis (jenis)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: infografis_bansos
-- Menyimpan data bantuan sosial
-- ============================================
CREATE TABLE IF NOT EXISTS infografis_bansos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_program VARCHAR(255) NOT NULL,
    jenis_bansos VARCHAR(100) NOT NULL,
    jumlah_penerima INT NOT NULL DEFAULT 0,
    total_nominal DECIMAL(15,2) NOT NULL DEFAULT 0,
    periode VARCHAR(50),
    tahun INT NOT NULL,
    deskripsi TEXT,
    status ENUM('draft', 'publish') DEFAULT 'publish',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tahun (tahun),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: layanan
-- Menyimpan data layanan publik desa
-- ============================================
CREATE TABLE IF NOT EXISTS layanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    deskripsi TEXT,
    persyaratan TEXT,
    prosedur TEXT,
    biaya VARCHAR(100),
    estimasi_waktu VARCHAR(100),
    kontak VARCHAR(100),
    icon VARCHAR(100),
    urutan INT DEFAULT 0,
    status ENUM('aktif', 'nonaktif', 'coming_soon') DEFAULT 'coming_soon',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_urutan (urutan),
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: profile_desa
-- Menyimpan data profil desa (visi, misi, sejarah, dll)
-- ============================================
CREATE TABLE IF NOT EXISTS profile_desa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori ENUM('visi', 'misi', 'sejarah', 'struktur', 'geografis', 'sambutan') NOT NULL,
    judul VARCHAR(255),
    konten TEXT NOT NULL,
    gambar VARCHAR(255),
    urutan INT DEFAULT 0,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_kategori (kategori),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: profile_desa_geografis
-- Menyimpan data geografis desa
-- ============================================
CREATE TABLE IF NOT EXISTS profile_desa_geografis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    luas_wilayah VARCHAR(100),
    jumlah_penduduk VARCHAR(100),
    koordinat_geografis VARCHAR(100),
    ketinggian VARCHAR(100),
    batas_utara VARCHAR(255),
    batas_selatan VARCHAR(255),
    batas_timur VARCHAR(255),
    batas_barat VARCHAR(255),
    kepadatan_penduduk VARCHAR(100),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: sambutan_kepala_desa
-- Menyimpan sambutan kepala desa untuk halaman home
-- ============================================
CREATE TABLE IF NOT EXISTS sambutan_kepala_desa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kepala_desa VARCHAR(100) NOT NULL,
    sambutan TEXT NOT NULL,
    foto VARCHAR(255),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: konten_home
-- Menyimpan konten halaman home/index.php
-- ============================================
CREATE TABLE IF NOT EXISTS konten_home (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section VARCHAR(50) NOT NULL UNIQUE,
    tagline VARCHAR(255),
    judul VARCHAR(255),
    deskripsi TEXT,
    tombol_text VARCHAR(100),
    tombol_link VARCHAR(255),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- INSERT DATA SAMPLE
-- ============================================

-- Insert Admin
-- Default password: admin123
-- Untuk generate hash password baru, jalankan: php admin/config/generate_password.php
-- Atau gunakan: password_hash('admin123', PASSWORD_DEFAULT) di PHP
-- Hash di bawah ini adalah hash untuk password "admin123"
INSERT INTO admin (username, password, nama_lengkap, email, role) VALUES
('admin', '$2y$10$/oi8fadgcwcJGwk1W94kE.vD66x.YFacYLFBv2gSFRgRYiFQ/Q5Ky', 'Administrator', 'admin@desalantekbarat.id', 'super_admin');

-- Insert Berita
INSERT INTO berita (judul, excerpt, konten, gambar, tanggal, penulis, status) VALUES
('Pembangunan Jalan Desa Meningkatkan Aksesibilitas', 
'Pemerintah Desa Lantek Barat telah menyelesaikan pembangunan jalan desa sepanjang 2 km yang menghubungkan beberapa dusun. Pembangunan ini diharapkan dapat meningkatkan aksesibilitas dan perekonomian masyarakat.',
'Pemerintah Desa Lantek Barat telah menyelesaikan pembangunan jalan desa sepanjang 2 km yang menghubungkan beberapa dusun. Pembangunan ini diharapkan dapat meningkatkan aksesibilitas dan perekonomian masyarakat. Jalan yang baru dibangun ini menggunakan material berkualitas tinggi dan dirancang untuk menahan beban kendaraan berat. Dengan adanya jalan ini, akses menuju pusat desa menjadi lebih mudah dan lancar.',
'assets/image/lb1.png', '2024-12-15', 'Admin Desa', 'publish'),

('Festival Budaya Desa Lantek Barat 2024',
'Desa Lantek Barat menggelar Festival Budaya tahunan yang menampilkan berbagai kesenian tradisional, kuliner lokal, dan produk UMKM. Acara ini diikuti oleh seluruh warga desa dan masyarakat sekitar.',
'Desa Lantek Barat menggelar Festival Budaya tahunan yang menampilkan berbagai kesenian tradisional, kuliner lokal, dan produk UMKM. Acara ini diikuti oleh seluruh warga desa dan masyarakat sekitar. Festival ini menjadi ajang untuk melestarikan budaya lokal sekaligus mempromosikan produk-produk unggulan desa. Berbagai pertunjukan seni tradisional seperti tari, musik, dan teater ditampilkan selama festival berlangsung.',
'assets/image/lb2.png', '2024-12-10', 'Admin Desa', 'publish'),

('Program Pemberdayaan UMKM Desa',
'Pemerintah Desa meluncurkan program pemberdayaan UMKM untuk meningkatkan kesejahteraan ekonomi masyarakat. Program ini mencakup pelatihan, bantuan modal, dan pendampingan bagi pelaku usaha kecil dan menengah.',
'Pemerintah Desa meluncurkan program pemberdayaan UMKM untuk meningkatkan kesejahteraan ekonomi masyarakat. Program ini mencakup pelatihan, bantuan modal, dan pendampingan bagi pelaku usaha kecil dan menengah. Program ini bertujuan untuk mengembangkan potensi ekonomi lokal dan menciptakan lapangan kerja baru bagi warga desa.',
'assets/image/lb3.png', '2024-12-05', 'Admin Desa', 'publish'),

('Pelatihan Digitalisasi untuk Masyarakat',
'Desa Lantek Barat mengadakan pelatihan digitalisasi untuk meningkatkan kemampuan masyarakat dalam menggunakan teknologi digital. Pelatihan ini diikuti oleh berbagai kalangan usia untuk meningkatkan literasi digital.',
'Desa Lantek Barat mengadakan pelatihan digitalisasi untuk meningkatkan kemampuan masyarakat dalam menggunakan teknologi digital. Pelatihan ini diikuti oleh berbagai kalangan usia untuk meningkatkan literasi digital. Materi pelatihan meliputi penggunaan smartphone, internet, media sosial, dan aplikasi digital lainnya yang bermanfaat untuk kehidupan sehari-hari.',
'assets/image/lb1.png', '2024-12-01', 'Admin Desa', 'publish'),

('Gotong Royong Pembersihan Lingkungan',
'Masyarakat Desa Lantek Barat melakukan gotong royong pembersihan lingkungan desa. Kegiatan ini melibatkan seluruh warga untuk menjaga kebersihan dan keindahan lingkungan desa yang lebih baik.',
'Masyarakat Desa Lantek Barat melakukan gotong royong pembersihan lingkungan desa. Kegiatan ini melibatkan seluruh warga untuk menjaga kebersihan dan keindahan lingkungan desa yang lebih baik. Kegiatan gotong royong ini dilakukan secara rutin setiap bulan untuk menjaga kebersihan dan kesehatan lingkungan.',
'assets/image/lb2.png', '2024-11-28', 'Admin Desa', 'publish'),

('Pembagian Bantuan Sosial untuk Warga',
'Pemerintah Desa menyalurkan bantuan sosial kepada warga yang membutuhkan. Bantuan ini diberikan untuk membantu meringankan beban ekonomi warga yang terdampak kondisi tertentu.',
'Pemerintah Desa menyalurkan bantuan sosial kepada warga yang membutuhkan. Bantuan ini diberikan untuk membantu meringankan beban ekonomi warga yang terdampak kondisi tertentu. Bantuan sosial ini merupakan bentuk kepedulian pemerintah desa terhadap kesejahteraan warganya.',
'assets/image/lb3.png', '2024-11-25', 'Admin Desa', 'publish'),

('Rapat Koordinasi Program Desa',
'Diadakan rapat koordinasi untuk membahas program-program pembangunan desa. Rapat ini melibatkan perangkat desa dan perwakilan masyarakat untuk merencanakan program yang lebih baik.',
'Diadakan rapat koordinasi untuk membahas program-program pembangunan desa. Rapat ini melibatkan perangkat desa dan perwakilan masyarakat untuk merencanakan program yang lebih baik. Rapat ini membahas berbagai program pembangunan yang akan dilaksanakan pada tahun mendatang.',
'assets/image/contohstruktur.jpg', '2024-11-20', 'Admin Desa', 'publish'),

('Kegiatan Posyandu untuk Balita',
'Posyandu Desa Lantek Barat mengadakan kegiatan rutin untuk memantau kesehatan balita. Kegiatan ini meliputi penimbangan, imunisasi, dan penyuluhan kesehatan untuk ibu dan balita.',
'Posyandu Desa Lantek Barat mengadakan kegiatan rutin untuk memantau kesehatan balita. Kegiatan ini meliputi penimbangan, imunisasi, dan penyuluhan kesehatan untuk ibu dan balita. Kegiatan posyandu ini dilakukan setiap bulan untuk memastikan kesehatan balita terjaga dengan baik.',
'assets/image/lb1.png', '2024-11-18', 'Admin Desa', 'publish'),

('Peningkatan Fasilitas Olahraga Desa',
'Pemerintah Desa melakukan renovasi dan peningkatan fasilitas olahraga untuk mendukung aktivitas olahraga masyarakat. Fasilitas yang ditingkatkan meliputi lapangan dan peralatan olahraga.',
'Pemerintah Desa melakukan renovasi dan peningkatan fasilitas olahraga untuk mendukung aktivitas olahraga masyarakat. Fasilitas yang ditingkatkan meliputi lapangan dan peralatan olahraga. Dengan adanya fasilitas olahraga yang memadai, diharapkan dapat meningkatkan minat masyarakat untuk berolahraga.',
'assets/image/lb2.png', '2024-11-15', 'Admin Desa', 'publish'),

('Workshop Pertanian Organik',
'Desa Lantek Barat mengadakan workshop pertanian organik untuk meningkatkan pengetahuan petani tentang teknik pertanian yang ramah lingkungan dan berkelanjutan.',
'Desa Lantek Barat mengadakan workshop pertanian organik untuk meningkatkan pengetahuan petani tentang teknik pertanian yang ramah lingkungan dan berkelanjutan. Workshop ini menghadirkan narasumber yang berpengalaman di bidang pertanian organik.',
'assets/image/lb3.png', '2024-11-12', 'Admin Desa', 'publish'),

('Peringatan Hari Pahlawan di Desa',
'Masyarakat Desa Lantek Barat memperingati Hari Pahlawan dengan berbagai kegiatan. Kegiatan ini bertujuan untuk mengenang jasa para pahlawan dan menanamkan nilai-nilai kepahlawanan kepada generasi muda.',
'Masyarakat Desa Lantek Barat memperingati Hari Pahlawan dengan berbagai kegiatan. Kegiatan ini bertujuan untuk mengenang jasa para pahlawan dan menanamkan nilai-nilai kepahlawanan kepada generasi muda. Berbagai kegiatan seperti upacara bendera, lomba, dan ceramah sejarah dilakukan untuk memperingati hari bersejarah ini.',
'assets/image/lb1.png', '2024-11-10', 'Admin Desa', 'publish'),

('Program Bantuan Pendidikan Anak',
'Pemerintah Desa memberikan bantuan pendidikan untuk anak-anak dari keluarga kurang mampu. Bantuan ini berupa perlengkapan sekolah dan beasiswa untuk mendukung pendidikan anak-anak desa.',
'Pemerintah Desa memberikan bantuan pendidikan untuk anak-anak dari keluarga kurang mampu. Bantuan ini berupa perlengkapan sekolah dan beasiswa untuk mendukung pendidikan anak-anak desa. Program ini bertujuan untuk memastikan semua anak di desa mendapatkan akses pendidikan yang layak.',
'assets/image/lb2.png', '2024-11-08', 'Admin Desa', 'publish');

-- Insert Galeri
INSERT INTO galeri (judul, gambar, deskripsi, kategori, urutan, status) VALUES
('Potensi Alam Desa', 'assets/image/lb1.png', 'Panorama alam yang asri menjadi daya tarik utama bagi wisatawan dan warga desa.', 'Potensi Alam', 1, 'aktif'),
('Budaya dan Tradisi', 'assets/image/lb2.png', 'Ragam budaya lokal terus dilestarikan melalui kegiatan adat dan kreasi generasi muda.', 'Budaya', 2, 'aktif'),
('Ekonomi Kreatif', 'assets/image/lb3.png', 'Produk UMKM dan hasil pertanian meningkatkan kesejahteraan warga secara berkelanjutan.', 'Ekonomi', 3, 'aktif'),
('Struktur Pemerintahan', 'assets/image/contohstruktur.jpg', 'Struktur organisasi pemerintahan Desa Lantek Barat.', 'Pemerintahan', 4, 'aktif'),
('Kegiatan Masyarakat', 'assets/image/lb1.png', 'Berbagai kegiatan gotong royong dan aktivitas masyarakat desa.', 'Kegiatan', 5, 'aktif'),
('Fasilitas Desa', 'assets/image/lb2.png', 'Fasilitas umum dan infrastruktur desa yang terus dikembangkan.', 'Infrastruktur', 6, 'aktif'),
('Pembangunan Infrastruktur', 'assets/image/lb3.png', 'Proyek pembangunan infrastruktur untuk meningkatkan kualitas hidup masyarakat.', 'Infrastruktur', 7, 'aktif'),
('Wisata Desa', 'assets/image/lb1.png', 'Potensi wisata lokal yang menjadi daya tarik bagi pengunjung.', 'Wisata', 8, 'aktif');

-- Insert Infografis Penduduk
INSERT INTO infografis_penduduk (total_penduduk, laki_laki, perempuan, kepala_keluarga, tahun) VALUES
(3200, 1650, 1550, 850, 2024);

-- Insert Infografis Penduduk Detail
INSERT INTO infografis_penduduk_detail (kelompok_umur, laki_laki, perempuan, tahun, urutan) VALUES
('0-17 tahun', 850, 820, 2024, 1),
('18-35 tahun', 420, 380, 2024, 2),
('36-55 tahun', 280, 250, 2024, 3),
('56+ tahun', 100, 100, 2024, 4);

-- Insert Profile Desa - Visi
INSERT INTO profile_desa (kategori, judul, konten, status) VALUES
('visi', 'Visi Desa', 'Mewujudkan Desa Lantek Barat yang Mandiri, Sejahtera, Berdaya Saing, dan Berbudaya dengan Pelayanan Publik yang Prima', 'aktif');

-- Insert Profile Desa - Misi
INSERT INTO profile_desa (kategori, judul, konten, status, urutan) VALUES
('misi', 'Misi 1', 'Meningkatkan kualitas pelayanan publik yang transparan, akuntabel, dan responsif terhadap kebutuhan masyarakat.', 'aktif', 1),
('misi', 'Misi 2', 'Mengembangkan potensi ekonomi lokal melalui pemberdayaan UMKM dan sektor pertanian yang berkelanjutan.', 'aktif', 2),
('misi', 'Misi 3', 'Meningkatkan kualitas sumber daya manusia melalui pendidikan, pelatihan, dan pengembangan keterampilan.', 'aktif', 3),
('misi', 'Misi 4', 'Memperkuat infrastruktur desa untuk mendukung aktivitas ekonomi dan kesejahteraan masyarakat.', 'aktif', 4),
('misi', 'Misi 5', 'Melestarikan nilai-nilai budaya dan adat istiadat lokal sebagai identitas desa.', 'aktif', 5),
('misi', 'Misi 6', 'Meningkatkan partisipasi aktif masyarakat dalam pembangunan desa melalui gotong royong dan kerjasama.', 'aktif', 6),
('misi', 'Misi 7', 'Mewujudkan tata kelola pemerintahan desa yang baik, bersih, dan bebas dari korupsi.', 'aktif', 7);

-- Insert Profile Desa - Sejarah
INSERT INTO profile_desa (kategori, judul, konten, status) VALUES
('sejarah', 'Sejarah Desa Lantek Barat', 
'Desa Lantek Barat memiliki sejarah panjang yang berawal dari masa kolonial. Nama "Lantek" sendiri berasal dari bahasa Madura yang memiliki makna filosofis tentang persatuan dan kebersamaan dalam menghadapi tantangan kehidupan.

Pada awalnya, wilayah ini merupakan kawasan pertanian yang subur dengan mayoritas penduduk bekerja sebagai petani dan peternak. Seiring berjalannya waktu, Desa Lantek Barat berkembang menjadi salah satu desa yang cukup maju di Kecamatan Galis, Kabupaten Bangkalan.

Tahun 1980-an menjadi periode penting dalam sejarah desa, dimana terjadi pembangunan infrastruktur dasar seperti jalan desa, irigasi pertanian, dan fasilitas pendidikan. Hal ini mendorong peningkatan kesejahteraan masyarakat dan pertumbuhan ekonomi lokal.

Di era modern, Desa Lantek Barat terus berkomitmen untuk meningkatkan kualitas hidup warganya melalui berbagai program pembangunan yang berkelanjutan. Dengan semangat gotong royong dan nilai-nilai budaya yang kuat, desa ini terus berkembang menjadi desa yang mandiri dan sejahtera.

Saat ini, Desa Lantek Barat dikenal sebagai desa yang memiliki potensi ekonomi kreatif, pertanian organik, dan pariwisata lokal yang terus dikembangkan untuk meningkatkan kesejahteraan masyarakat secara berkelanjutan.', 
'aktif');

-- Insert Profile Desa - Struktur
INSERT INTO profile_desa (kategori, judul, konten, gambar, status) VALUES
('struktur', 'Struktur Pemerintahan Desa', 
'Struktur organisasi pemerintahan Desa Lantek Barat yang terdiri dari Kepala Desa, Perangkat Desa, dan Badan Permusyawaratan Desa (BPD).',
'assets/image/contohstruktur.jpg', 
'aktif');

-- Insert Profile Desa Geografis
INSERT INTO profile_desa_geografis (luas_wilayah, jumlah_penduduk, koordinat_geografis, ketinggian, batas_utara, batas_selatan, batas_timur, batas_barat, kepadatan_penduduk) VALUES
('± 4,35 km² (435 hektar)', 'Sekitar 3.200 jiwa', '7°XX\'XX" LS, 112°XX\'XX" BT', '± 50-150 meter di atas permukaan laut', 
'Desa [Nama Desa Utara]', 'Desa [Nama Desa Selatan]', 'Desa [Nama Desa Timur]', 'Desa [Nama Desa Barat]', 
'± 736 jiwa/km²');

-- Insert Sambutan Kepala Desa
INSERT INTO sambutan_kepala_desa (nama_kepala_desa, sambutan, status) VALUES
('---', 
'Assalamualaikum Warahmatullahi Wabarakatuh

Puji syukur kehadirat Allah SWT, atas rahmat dan karunia-Nya, kami dapat menyajikan Website Resmi Desa Lantek Barat ini sebagai media informasi dan komunikasi antara Pemerintah Desa dengan seluruh masyarakat Desa Lantek Barat serta masyarakat luas.

Melalui website ini, kami berharap dapat memberikan kemudahan akses informasi mengenai profil desa, program pembangunan, layanan publik, serta berbagai kegiatan yang dilaksanakan di Desa Lantek Barat. Kami mengajak seluruh elemen masyarakat untuk bersama-sama membangun desa yang lebih maju, sejahtera, dan berdaya saing.

Semoga website ini dapat menjadi jembatan komunikasi yang efektif dan bermanfaat bagi semua pihak. Terima kasih atas perhatian dan dukungannya.

Wassalamualaikum Warahmatullahi Wabarakatuh', 
'aktif');

-- Insert Konten Home (Hero Section)
INSERT INTO konten_home (section, tagline, judul, deskripsi, tombol_text, tombol_link, status) VALUES
('hero', 
'Selamat Datang', 
'Website Resmi Desa Lantek Barat', 
'Jelajahi informasi terkini mengenai profil desa, layanan publik, kegiatan warga, serta potensi unggulan yang kami banggakan bersama.',
'Kenal Lebih Dekat',
'profile_desa.php',
'aktif');

-- Insert Layanan (Coming Soon)
INSERT INTO layanan (nama_layanan, slug, deskripsi, status, urutan) VALUES
('Pelayanan Administrasi Kependudukan', 'pelayanan-administrasi-kependudukan', 'Layanan untuk mengurus berbagai dokumen kependudukan seperti KTP, KK, dan surat-surat lainnya.', 'coming_soon', 1),
('Pelayanan Surat Keterangan', 'pelayanan-surat-keterangan', 'Layanan untuk mengurus berbagai surat keterangan seperti surat keterangan tidak mampu, surat keterangan domisili, dll.', 'coming_soon', 2),
('Pelayanan Izin Usaha', 'pelayanan-izin-usaha', 'Layanan untuk mengurus perizinan usaha dan perdagangan di wilayah desa.', 'coming_soon', 3),
('Pelayanan Informasi Publik', 'pelayanan-informasi-publik', 'Layanan untuk mendapatkan informasi publik mengenai desa dan program-program pembangunan.', 'coming_soon', 4);

-- ============================================
-- END OF DATABASE SETUP
-- ============================================

