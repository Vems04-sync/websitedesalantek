<?php
/**
 * Konfigurasi Database
 * File ini berisi konfigurasi untuk koneksi ke database
 */

// Konfigurasi Database
// Sesuaikan dengan konfigurasi database Anda
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
// Nama database sesuai dengan yang ada di database.sql
define('DB_NAME', 'desalantek');
define('DB_CHARSET', 'utf8mb4');

/**
 * Fungsi untuk membuat koneksi ke database
 * @return mysqli|false Koneksi database atau false jika gagal
 */
function getDBConnection() {
    static $conn = null;
    
    if ($conn === null) {
        try {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            // Set charset
            $conn->set_charset(DB_CHARSET);
            
            // Check connection
            if ($conn->connect_error) {
                die("Koneksi database gagal: " . $conn->connect_error);
            }
        } catch (Exception $e) {
            die("Error koneksi database: " . $e->getMessage());
        }
    }
    
    return $conn;
}

/**
 * Fungsi untuk menutup koneksi database
 */
function closeDBConnection() {
    $conn = getDBConnection();
    if ($conn) {
        $conn->close();
    }
}

/**
 * Fungsi helper untuk escape string (mencegah SQL injection)
 * @param string $string String yang akan di-escape
 * @return string String yang sudah di-escape
 */
function escapeString($string) {
    $conn = getDBConnection();
    return $conn->real_escape_string($string);
}

/**
 * Fungsi untuk menjalankan query
 * @param string $query Query SQL
 * @return mysqli_result|bool Hasil query
 */
function executeQuery($query) {
    $conn = getDBConnection();
    return $conn->query($query);
}

/**
 * Fungsi untuk mendapatkan data dari query (SELECT)
 * @param string $query Query SELECT
 * @return array Array hasil query
 */
function fetchAll($query) {
    $result = executeQuery($query);
    $data = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    
    return $data;
}

/**
 * Fungsi untuk mendapatkan satu baris data dari query (SELECT)
 * @param string $query Query SELECT
 * @return array|null Array hasil query atau null jika tidak ada
 */
function fetchOne($query) {
    $result = executeQuery($query);
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

