<?php
require 'config/auth_check.php';
require 'config/database.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);
$mhs = $stmt->fetch();

if (!$mhs) {
    header('Location: index.php');
    exit;
}

$errors = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nim = filter_input(INPUT_POST, 'nim', FILTER_SANITIZE_STRING);
    $nama = filter_input(INPUT_POST, 'nama', FILTER_SANITIZE_STRING);
    $jurusan = filter_input(INPUT_POST, 'jurusan', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $no_hp = filter_input(INPUT_POST, 'no_hp', FILTER_SANITIZE_STRING);
    $alamat = filter_input(INPUT_POST, 'alamat', FILTER_SANITIZE_STRING);
    $foto_lama = $_POST['foto_lama'];
    $foto_baru = $foto_lama;

    // Proses upload foto baru jika ada
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
        $target_dir = "assets/uploads/";
        $foto_baru = time() . '_' . basename($_FILES["foto"]["name"]);
        $target_file = $target_dir . $foto_baru;

        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            // Hapus foto lama jika ada
            if ($foto_lama && file_exists($target_dir . $foto_lama)) {
                unlink($target_dir . $foto_lama);
            }
        } else {
            $errors[] = "Gagal mengupload foto baru.";
        }
    }

    if (empty($nim) || empty($nama) || empty($jurusan) || !$email) {
        $errors[] = "NIM, Nama, Jurusan, dan Email valid wajib diisi.";
    }

    if (empty($errors)) {
        $sql = "UPDATE mahasiswa SET nim=?, nama=?, jurusan=?, email=?, no_hp=?, alamat=?, foto=? WHERE id=?";
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nim, $nama, $jurusan, $email, $no_hp, $alamat, $foto_baru, $id]);
            header("Location: index.php?status=sukses_edit");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Gagal memperbarui data: " . $e->getMessage();
        }
    }
}
?>

<?php include 'templates/header.php'; ?>

<h3>Edit Data Mahasiswa</h3>
<hr>

<div class="card">
    <div class="card-body">
        <form action="edit_mahasiswa.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="foto_lama" value="<?php echo htmlspecialchars($mhs['foto']); ?>">
             <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" class="form-control" id="nim" name="nim" value="<?php echo htmlspecialchars($mhs['nim']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($mhs['nama']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="jurusan" class="form-label">Jurusan</label>
                    <input type="text" class="form-control" id="jurusan" name="jurusan" value="<?php echo htmlspecialchars($mhs['jurusan']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($mhs['email']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="no_hp" class="form-label">No. HP</label>
                    <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?php echo htmlspecialchars($mhs['no_hp']); ?>">
                </div>
                 <div class="col-md-6 mb-3">
                    <label for="foto" class="form-label">Ganti Foto (Opsional)</label>
                    <input class="form-control" type="file" id="foto" name="foto">
                    <?php if ($mhs['foto']): ?>
                        <small class="form-text text-muted">Foto saat ini: <?php echo htmlspecialchars($mhs['foto']); ?></small>
                    <?php endif; ?>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3"><?php echo htmlspecialchars($mhs['alamat']); ?></textarea>
                </div>
            </div>
            <a href="index.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save-fill"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>

<?php include 'templates/footer.php'; ?>