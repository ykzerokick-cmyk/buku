<?php
// includes/header.php
// Menentukan path relatif berdasarkan lokasi file (root atau folder /tamu)
$base = (strpos($_SERVER['PHP_SELF'], '/tamu/') !== false) ? '../' : '';
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pendataan Buku Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <nav class="sidebar d-flex flex-column p-3 text-white">
        <a href="<?= $base ?>dashboard.php" class="d-flex align-items-center mb-4 text-white text-decoration-none">
            <i class="bi bi-journal-bookmark-fill fs-3 me-2"></i>
            <span class="fs-5 fw-bold">Buku Tamu</span>
        </a>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="<?= $base ?>dashboard.php" class="nav-link text-white <?= $current=='dashboard.php' ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="<?= $base ?>tamu/list.php" class="nav-link text-white <?= $current=='list.php' ? 'active' : '' ?>">
                    <i class="bi bi-people-fill me-2"></i> Data Tamu
                </a>
            </li>
            <li>
                <a href="<?= $base ?>tamu/add.php" class="nav-link text-white <?= $current=='add.php' ? 'active' : '' ?>">
                    <i class="bi bi-person-plus-fill me-2"></i> Tambah Tamu
                </a>
            </li>
            <li>
                <a href="<?= $base ?>tamu/laporan.php" class="nav-link text-white <?= $current=='laporan.php' ? 'active' : '' ?>">
                    <i class="bi bi-printer-fill me-2"></i> Cetak Laporan
                </a>
            </li>
        </ul>
        <hr>
        <div class="dropdown">
            <span class="d-flex align-items-center text-white text-decoration-none">
                <i class="bi bi-person-circle fs-4 me-2"></i>
                <strong><?= htmlspecialchars($_SESSION['admin_username'] ?? '') ?></strong>
            </span>
            <a href="<?= $base ?>logout.php" class="btn btn-outline-light btn-sm mt-2 w-100">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </nav>

    <!-- Main content -->
    <main class="content p-4 w-100">
