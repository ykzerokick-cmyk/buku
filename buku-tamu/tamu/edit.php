<?php
require_once '../includes/auth.php';
require_once '../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$errors = [];

// Ambil data tamu berdasarkan id
$stmt = $conn->prepare("SELECT * FROM tamu WHERE id = :id");
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$tamu = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tamu) {
    $_SESSION['msg'] = "Data tamu tidak ditemukan!";
    $_SESSION['msg_type'] = "danger";
    header("Location: list.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = clean_input($_POST['nama'] ?? '');
    $instansi  = clean_input($_POST['instansi'] ?? '');
    $no_hp     = clean_input($_POST['no_hp'] ?? '');
    $email     = clean_input($_POST['email'] ?? '');
    $alamat    = clean_input($_POST['alamat'] ?? '');
    $keperluan = clean_input($_POST['keperluan'] ?? '');
    $tanggal   = clean_input($_POST['tanggal'] ?? '');
    $jam       = clean_input($_POST['jam'] ?? '');

    if (empty($nama)) $errors[] = "Nama wajib diisi.";
    if (empty($keperluan)) $errors[] = "Keperluan wajib diisi.";
    if (empty($tanggal)) $errors[] = "Tanggal wajib diisi.";
    if (empty($jam)) $errors[] = "Jam wajib diisi.";
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Format email tidak valid.";
    if (!empty($no_hp) && !preg_match('/^[0-9+\-\s]+$/', $no_hp)) $errors[] = "Format nomor HP tidak valid.";

    if (empty($errors)) {
        $sql = "UPDATE tamu SET nama=:nama, instansi=:instansi, no_hp=:no_hp, email=:email,
                alamat=:alamat, keperluan=:keperluan, tanggal=:tanggal, jam=:jam WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':instansi', $instansi);
        $stmt->bindParam(':no_hp', $no_hp);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':alamat', $alamat);
        $stmt->bindParam(':keperluan', $keperluan);
        $stmt->bindParam(':tanggal', $tanggal);
        $stmt->bindParam(':jam', $jam);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $_SESSION['msg'] = "Data tamu berhasil diperbarui!";
            $_SESSION['msg_type'] = "success";
            header("Location: list.php");
            exit;
        } else {
            $errors[] = "Gagal memperbarui data.";
        }
    } else {
        // Agar form tetap menampilkan input terbaru jika ada error
        $tamu = array_merge($tamu, $_POST);
    }
}

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Edit Data Tamu</h3>
    <a href="list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" action="">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($tamu['nama']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Instansi / Perusahaan</label>
                    <input type="text" name="instansi" class="form-control" value="<?= htmlspecialchars($tamu['instansi']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($tamu['no_hp']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($tamu['email']) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($tamu['alamat']) ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Keperluan <span class="text-danger">*</span></label>
                    <input type="text" name="keperluan" class="form-control" value="<?= htmlspecialchars($tamu['keperluan']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($tamu['tanggal']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jam <span class="text-danger">*</span></label>
                    <input type="time" name="jam" class="form-control" value="<?= htmlspecialchars(substr($tamu['jam'],0,5)) ?>" required>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
                <a href="list.php" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
