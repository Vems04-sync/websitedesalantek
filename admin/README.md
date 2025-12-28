# Database Website Desa Lantek Barat

## Instalasi Database

### 1. Import Database

Untuk mengimpor database ke MySQL/MariaDB, ikuti langkah berikut:

#### Menggunakan phpMyAdmin:
1. Buka phpMyAdmin di browser
2. Buat database baru dengan nama `desa_lantek_barat` (opsional, karena SQL file sudah include CREATE DATABASE)
3. Pilih database tersebut
4. Klik tab "Import"
5. Pilih file `database.sql`
6. Klik "Go" untuk mengimpor

#### Menggunakan Command Line:
```bash
mysql -u root -p < database.sql
```

#### Menggunakan MySQL Workbench:
1. Buka MySQL Workbench
2. Connect ke server MySQL
3. File > Run SQL Script
4. Pilih file `database.sql`
5. Klik "Run"

### 2. Konfigurasi Database

Edit file `config/database.php` dan sesuaikan dengan konfigurasi database Anda:

```php
define('DB_HOST', 'localhost');  // Host database
define('DB_USER', 'root');        // Username database
define('DB_PASS', '');            // Password database
define('DB_NAME', 'desa_lantek_barat'); // Nama database
```

## Struktur Database

### Tabel-tabel yang tersedia:

1. **admin** - Data admin untuk login
2. **berita** - Data berita desa
3. **galeri** - Data galeri foto
4. **infografis_penduduk** - Data demografi penduduk
5. **infografis_penduduk_detail** - Detail distribusi penduduk berdasarkan umur
6. **infografis_apb** - Data APB Desa (Anggaran Pendapatan dan Belanja)
7. **infografis_apb_detail** - Detail APB Desa per kategori
8. **infografis_bansos** - Data bantuan sosial
9. **layanan** - Data layanan publik desa
10. **profile_desa** - Data profil desa (visi, misi, sejarah, dll)
11. **profile_desa_geografis** - Data geografis desa
12. **sambutan_kepala_desa** - Sambutan kepala desa untuk halaman home

## Default Login Admin

Setelah database diimport, Anda dapat login dengan:

- **Username:** `admin`
- **Password:** `admin123`

**PENTING:** 
1. Jika password hash di database tidak bekerja, generate hash baru dengan menjalankan:
   ```bash
   php admin/config/generate_password.php
   ```
   Atau buat file PHP sederhana:
   ```php
   <?php
   echo password_hash('admin123', PASSWORD_DEFAULT);
   ```
   Kemudian update hash di tabel admin.

2. Segera ubah password default setelah login pertama kali!

## Penggunaan di PHP

Untuk menggunakan database di file PHP, include file config:

```php
require_once __DIR__ . '/config/database.php';

// Contoh: Mengambil semua berita
$berita = fetchAll("SELECT * FROM berita WHERE status = 'publish' ORDER BY tanggal DESC");

// Contoh: Mengambil satu berita
$berita = fetchOne("SELECT * FROM berita WHERE id = 1");

// Contoh: Insert data
$query = "INSERT INTO berita (judul, excerpt, gambar, tanggal, penulis, status) 
          VALUES ('Judul Berita', 'Excerpt...', 'gambar.jpg', '2024-12-20', 'Admin', 'publish')";
executeQuery($query);

// Contoh: Update data
$query = "UPDATE berita SET judul = 'Judul Baru' WHERE id = 1";
executeQuery($query);

// Contoh: Delete data
$query = "DELETE FROM berita WHERE id = 1";
executeQuery($query);
```

## Data Sample

Database sudah dilengkapi dengan data sample untuk:
- 12 berita
- 8 foto galeri
- Data penduduk tahun 2024
- Visi dan Misi desa
- Sejarah desa
- Data geografis desa
- Sambutan kepala desa
- 4 layanan (coming soon)

## Catatan Penting

1. Pastikan MySQL/MariaDB sudah berjalan sebelum mengimpor database
2. Pastikan user database memiliki hak akses untuk CREATE, INSERT, UPDATE, DELETE
3. Backup database secara berkala
4. Gunakan prepared statements untuk query yang melibatkan input user (untuk keamanan lebih baik)
5. Jangan lupa untuk mengubah password default admin setelah instalasi

## Troubleshooting

### Error: "Access denied for user"
- Periksa username dan password di `config/database.php`
- Pastikan user memiliki hak akses ke database

### Error: "Unknown database"
- Pastikan database sudah dibuat atau import SQL file yang lengkap
- Periksa nama database di `config/database.php`

### Error: "Table doesn't exist"
- Pastikan semua tabel sudah terimport dengan benar
- Coba import ulang file `database.sql`

