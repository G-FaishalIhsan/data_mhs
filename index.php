<?php
// Proteksi halaman
require 'config/auth_check.php';
require 'config/database.php';

// Ambil semua data mahasiswa
$stmt = $pdo->query("SELECT * FROM mahasiswa ORDER BY nama ASC");
$mahasiswa_list = $stmt->fetchAll();
?>

<?php include 'templates/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Mahasiswa</h3>
    <a href="tambah_mahasiswa.php" class="btn btn-primary">
        <i class="bi bi-plus-circle-fill"></i> Tambah Mahasiswa
    </a>
</div>

<?php if (isset($_GET['status'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php
            if ($_GET['status'] == 'sukses_tambah') echo "Data mahasiswa berhasil ditambahkan!";
            if ($_GET['status'] == 'sukses_edit') echo "Data mahasiswa berhasil diperbarui!";
            if ($_GET['status'] == 'sukses_hapus') echo "Data mahasiswa berhasil dihapus!";
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($mahasiswa_list) > 0): ?>
                        <?php foreach ($mahasiswa_list as $index => $mhs): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td>
                                    <?php if (!empty($mhs['foto'])): ?>
                                        <img src="assets/uploads/<?php echo htmlspecialchars($mhs['foto']); ?>" alt="Foto <?php echo htmlspecialchars($mhs['nama']); ?>" width="50" class="img-thumbnail">
                                    <?php else: ?>
                                        <img src="https://via.placeholder.com/50" alt="No Photo" width="50" class="img-thumbnail">
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($mhs['nim']); ?></td>
                                <td><?php echo htmlspecialchars($mhs['nama']); ?></td>
                                <td><?php echo htmlspecialchars($mhs['jurusan']); ?></td>
                                <td><?php echo htmlspecialchars($mhs['email']); ?></td>
                                <td><?php echo htmlspecialchars($mhs['no_hp']); ?></td>
                                <td>
                                    <a href="edit_mahasiswa.php?id=<?php echo $mhs['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="hapus_mahasiswa.php?id=<?php echo $mhs['id']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                        <i class="bi bi-trash3-fill"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">Belum ada data mahasiswa.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>