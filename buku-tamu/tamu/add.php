<?php
require_once '../includes/auth.php';
require_once '../config/database.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = clean_input($_POST['nama'] ?? '');
    $instansi  = clean_input($_POST['instansi'] ?? '');
    $no_hp     = clean_input($_POST['no_hp'] ?? '');
    $email     = clean_input($_POST['email'] ?? '');
    $alamat    = clean_input($_POST['alamat'] ?? '');
    $keperluan = clean_input($_POST['keperluan'] ?? '');
    $tanggal   = clean_input($_POST['tanggal'] ?? '');
    $jam       = clean_input($_POST['jam'] ?? '');

    // Validasi
    if (empty($nama)) $errors[] = "Nama wajib diisi.";
    if (empty($keperluan)) $errors[] = "Keperluan wajib diisi.";
    if (empty($tanggal)) $errors[] = "Tanggal wajib diisi.";
    if (empty($jam)) $errors[] = "Jam wajib diisi.";
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Format email tidak valid.";
    if (!empty($no_hp) && !preg_match('/^[0-9+\-\s]+$/', $no_hp)) $errors[] = "Format nomor HP tidak valid.";

    if (empty($errors)) {
        $sql = "INSERT INTO tamu (nama, instansi, no_hp, email, alamat, keperluan, tanggal, jam)
                VALUES (:nama, :instansi, :no_hp, :email, :alamat, :keperluan, :tanggal, :jam)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':instansi', $instansi);
        $stmt->bindParam(':no_hp', $no_hp);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':alamat', $alamat);
        $stmt->bindParam(':keperluan', $keperluan);
        $stmt->bindParam(':tanggal', $tanggal);
        $stmt->bindParam(':jam', $jam);

        if ($stmt->execute()) {
            $_SESSION['msg'] = "Data tamu berhasil ditambahkan!";
            $_SESSION['msg_type'] = "success";
            header("Location: list.php");
            exit;
        } else {
            $errors[] = "Gagal menyimpan data.";
        }
    }
}

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Tambah Data Tamu</h3>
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
                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Instansi / Perusahaan</label>
                    <input type="text" name="instansi" class="form-control" value="<?= htmlspecialchars($_POST['instansi'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Keperluan <span class="text-danger">*</span></label>
                    <input type="text" name="keperluan" class="form-control" value="<?= htmlspecialchars($_POST['keperluan'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($_POST['tanggal'] ?? date('Y-m-d')) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jam <span class="text-danger">*</span></label>
                    <input type="time" name="jam" class="form-control" value="<?= htmlspecialchars($_POST['jam'] ?? date('H:i')) ?>" required>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                <a href="list.php" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
