<?php
/**
 * config/database.php
 * Koneksi database menggunakan PDO (lebih aman & mendukung prepared statement)
 */

$host = "localhost";
$db_name = "db_buku_tamu";
$username = "root";
$password = ""; // sesuaikan dengan password MySQL XAMPP Anda (default kosong)

try {
    $conn = new PDO(
        "mysql:host=" . $host . ";dbname=" . $db_name . ";charset=utf8mb4",
        $username,
        $password
    );
    // Tampilkan error sebagai exception agar mudah di-debug
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Gunakan native prepared statement (mencegah SQL Injection)
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
