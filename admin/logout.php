<?php
/**
 * Logout Admin
 * File ini untuk logout admin dan menghapus session
 */

require_once __DIR__ . '/config/auth.php';

// Logout user
logoutUser();

// Redirect ke halaman login
header('Location: login.php?logout=success');
exit();

