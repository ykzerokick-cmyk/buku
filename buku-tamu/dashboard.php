<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

// Total tamu
$total_tamu = $conn->query("SELECT COUNT(*) FROM tamu")->fetchColumn();

// Tamu hari ini
$stmt = $conn->prepare("SELECT COUNT(*) FROM tamu WHERE tanggal = :today");
$today = date('Y-m-d');
$stmt->bindParam(':today', $today);
$stmt->execute();
$tamu_hari_ini = $stmt->fetchColumn();

// Tamu bulan ini
$stmt = $conn->prepare("SELECT COUNT(*) FROM tamu WHERE MONTH(tanggal) = :bulan AND YEAR(tanggal) = :tahun");
$bulan = date('m');
$tahun = date('Y');
$stmt->bindParam(':bulan', $bulan);
$stmt->bindParam(':tahun', $tahun);
$stmt->execute();
$tamu_bulan_ini = $stmt->fetchColumn();

// 5 tamu terbaru
$tamu_terbaru = $conn->query("SELECT * FROM tamu ORDER BY id DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

require_once 'includes/header.php';
?>

<h3 class="mb-1">Dashboard</h3>
<p class="text-muted">Selamat datang, <strong><?= htmlspecialchars($_SESSION['admin_nama']) ?></strong> 👋</p>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card-stat bg-blue d-flex justify-content-between align-items-center">
            <div>
                <div class="fs-2 fw-bold"><?= $total_tamu ?></div>
                <div>Total Tamu</div>
            </div>
            <i class="bi bi-people-fill icon"></i>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-stat bg-green d-flex justify-content-between align-items-center">
            <div>
                <div class="fs-2 fw-bold"><?= $tamu_hari_ini ?></div>
                <div>Tamu Hari Ini</div>
            </div>
            <i class="bi bi-calendar-check-fill icon"></i>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-stat bg-orange d-flex justify-content-between align-items-center">
            <div>
                <div class="fs-2 fw-bold"><?= $tamu_bulan_ini ?></div>
                <div>Tamu Bulan Ini</div>
            </div>
            <i class="bi bi-calendar-month-fill icon"></i>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title mb-3"><i class="bi bi-clock-history"></i> Tamu Terbaru</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Instansi</th>
                        <th>Keperluan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (count($tamu_terbaru) > 0): ?>
                    <?php $no = 1; foreach ($tamu_terbaru as $t): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($t['nama']) ?></td>
                            <td><?= htmlspecialchars($t['instansi']) ?></td>
                            <td><?= htmlspecialchars($t['keperluan']) ?></td>
                            <td><?= date('d-m-Y', strtotime($t['tanggal'])) ?></td>
                            <td><?= date('H:i', strtotime($t['jam'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center text-muted">Belum ada data tamu</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <a href="tamu/list.php" class="btn btn-sm btn-primary">Lihat Semua Data <i class="bi bi-arrow-right"></i></a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
