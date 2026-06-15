<?php
/**
 * includes/auth.php
 * Proteksi akses halaman admin.
 * Wajib di-include (require_once) di bagian PALING ATAS setiap halaman admin.
 */

// Mulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika belum login, redirect ke halaman login
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_username'])) {
    header("Location: " . (strpos($_SERVER['PHP_SELF'], '/tamu/') !== false ? '../login.php' : 'login.php'));
    exit;
}

/**
 * Fungsi sanitasi input sederhana
 * Mencegah XSS dengan htmlspecialchars
 */
function clean_input($data)
{
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}
