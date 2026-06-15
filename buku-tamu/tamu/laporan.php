<?php
require_once '../includes/auth.php';
require_once '../config/database.php';

$tgl_awal = clean_input($_GET['tgl_awal'] ?? '');
$tgl_akhir = clean_input($_GET['tgl_akhir'] ?? '');
$cetak = isset($_GET['cetak']);

$where = "";
$params = [];
if (!empty($tgl_awal) && !empty($tgl_akhir)) {
    $where = "WHERE tanggal BETWEEN :tgl_awal AND :tgl_akhir";
    $params[':tgl_awal'] = $tgl_awal;
    $params[':tgl_akhir'] = $tgl_akhir;
}

$sql = "SELECT * FROM tamu $where ORDER BY tanggal ASC, jam ASC";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($cetak) {
    // Halaman khusus cetak (tanpa sidebar)
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Laporan Data Tamu</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body { padding: 30px; }
            @media print {
                .no-print { display: none; }
            }
        </style>
    </head>
    <body onload="window.print()">
        <div class="text-center mb-4">
            <h4>LAPORAN DATA BUKU TAMU</h4>
            <?php if (!empty($tgl_awal) && !empty($tgl_akhir)): ?>
                <p>Periode: <?= date('d-m-Y', strtotime($tgl_awal)) ?> s/d <?= date('d-m-Y', strtotime($tgl_akhir)) ?></p>
            <?php else: ?>
                <p>Seluruh Data</p>
            <?php endif; ?>
        </div>
        <table class="table table-bordered table-sm">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>Nama</th>
                    <th>Instansi</th>
                    <th>No. HP</th>
                    <th>Keperluan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                </tr>
            </thead>
            <tbody>
            <?php if (count($data) > 0): ?>
                <?php $no = 1; foreach ($data as $t): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= htmlspecialchars($t['nama']) ?></td>
                        <td><?= htmlspecialchars($t['instansi']) ?></td>
                        <td><?= htmlspecialchars($t['no_hp']) ?></td>
                        <td><?= htmlspecialchars($t['keperluan']) ?></td>
                        <td><?= date('d-m-Y', strtotime($t['tanggal'])) ?></td>
                        <td><?= date('H:i', strtotime($t['jam'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        <p class="text-end mt-5">
            Surakarta, <?= date('d-m-Y') ?><br><br><br><br>
            ( ___________________ )
        </p>
        <div class="no-print text-center">
            <button class="btn btn-secondary" onclick="window.close()">Tutup</button>
        </div>
    </body>
    </html>
    <?php
    exit;
}

require_once '../includes/header.php';
?>

<h3 class="mb-3">Cetak Laporan Data Tamu</h3>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Tanggal Awal</label>
                <input type="date" name="tgl_awal" class="form-control" value="<?= htmlspecialchars($tgl_awal) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="tgl_akhir" class="form-control" value="<?= htmlspecialchars($tgl_akhir) ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Filter</button>
                <a href="laporan.php" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card mt-3">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-3">
            <h5 class="mb-0">Preview Data (<?= count($data) ?> data)</h5>
            <a href="laporan.php?cetak=1&tgl_awal=<?= urlencode($tgl_awal) ?>&tgl_akhir=<?= urlencode($tgl_akhir) ?>"
               target="_blank" class="btn btn-success">
                <i class="bi bi-printer-fill"></i> Cetak Laporan
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Instansi</th>
                        <th>No. HP</th>
                        <th>Keperluan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (count($data) > 0): ?>
                    <?php $no = 1; foreach ($data as $t): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($t['nama']) ?></td>
                            <td><?= htmlspecialchars($t['instansi']) ?></td>
                            <td><?= htmlspecialchars($t['no_hp']) ?></td>
                            <td><?= htmlspecialchars($t['keperluan']) ?></td>
                            <td><?= date('d-m-Y', strtotime($t['tanggal'])) ?></td>
                            <td><?= date('H:i', strtotime($t['jam'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
