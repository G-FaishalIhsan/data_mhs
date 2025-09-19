<?php
require 'config/auth_check.php';
require 'config/database.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitasi dan validasi input
    $nim = filter_input(INPUT_POST, 'nim', FILTER_SANITIZE_STRING);
    $nama = filter_input(INPUT_POST, 'nama', FILTER_SANITIZE_STRING);
    $jurusan = filter_input(INPUT_POST, 'jurusan', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $no_hp = filter_input(INPUT_POST, 'no_hp', FILTER_SANITIZE_STRING);
    $alamat = filter_input(INPUT_POST, 'alamat', FILTER_SANITIZE_STRING);

    $foto_name = null;

    // Proses upload foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
        $target_dir = "assets/uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        $foto_name = time() . '_' . basename($_FILES["foto"]["name"]);
        $target_file = $target_dir . $foto_name;

        // Pindahkan file ke folder uploads
        if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            $errors[] = "Gagal mengupload foto.";
        }
    }

    if (empty($nim) || empty($nama) || empty($jurusan) || !$email) {
        $errors[] = "NIM, Nama, Jurusan, dan Email valid wajib diisi.";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO mahasiswa (nim, nama, jurusan, email, no_hp, alamat, foto) VALUES (?, ?, ?, ?, ?, ?, ?)";
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nim, $nama, $jurusan, $email, $no_hp, $alamat, $foto_name]);
            header("Location: index.php?status=sukses_tambah");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Gagal menyimpan data: " . $e->getMessage();
        }
    }
}
?>

<?php include 'templates/header.php'; ?>

<h3>Tambah Data Mahasiswa</h3>
<hr>

<div class="card">
    <div class="card-body">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <p class="mb-0"><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="tambah_mahasiswa.php" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" class="form-control" id="nim" name="nim" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="jurusan" class="form-label">Jurusan</label>
                    <input type="text" class="form-control" id="jurusan" name="jurusan" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="no_hp" class="form-label">No. HP</label>
                    <input type="text" class="form-control" id="no_hp" name="no_hp">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="foto" class="form-label">Foto</label>
                    <input class="form-control" type="file" id="foto" name="foto">
                </div>
                <div class="col-md-12 mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3"></textarea>
                </div>
            </div>
            <a href="index.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save-fill"></i> Simpan Data
            </button>
        </form>
    </div>
</div>

<?php include 'templates/footer.php'; ?>