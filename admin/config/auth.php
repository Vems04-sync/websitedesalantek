<?php
/**
 * Authentication Helper Functions
 * File ini berisi fungsi-fungsi untuk manajemen session dan autentikasi
 */

// Mulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Cek apakah user sudah login
 * @return bool True jika sudah login, false jika belum
 */
function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Cek apakah user sudah login, jika belum redirect ke login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Cek apakah user sudah login, jika sudah redirect ke dashboard
 */
function requireGuest() {
    if (isLoggedIn()) {
        header('Location: dashboard.php');
        exit();
    }
}

/**
 * Login user
 * @param array $userData Data user dari database
 */
function loginUser($userData) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_id'] = $userData['id'];
    $_SESSION['admin_username'] = $userData['username'];
    $_SESSION['admin_nama'] = $userData['nama_lengkap'];
    $_SESSION['admin_email'] = $userData['email'];
    $_SESSION['admin_role'] = $userData['role'];
}

/**
 * Logout user
 */
function logoutUser() {
    $_SESSION = array();
    
    // Hapus cookie session jika ada
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Hancurkan session
    session_destroy();
}

/**
 * Get current logged in user data
 * @return array|null Data user atau null jika belum login
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['admin_id'],
        'username' => $_SESSION['admin_username'],
        'nama_lengkap' => $_SESSION['admin_nama'],
        'email' => $_SESSION['admin_email'],
        'role' => $_SESSION['admin_role']
    ];
}

