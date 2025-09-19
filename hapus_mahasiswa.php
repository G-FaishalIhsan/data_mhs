<?php
require 'config/auth_check.php';
require 'config/database.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

try {
    // 1. Ambil nama file foto sebelum menghapus record dari DB
    $stmt = $pdo->prepare("SELECT foto FROM mahasiswa WHERE id = ?");
    $stmt->execute([$id]);
    $mhs = $stmt->fetch();
    $foto_file = $mhs['foto'] ?? null;

    // 2. Hapus record dari database
    $stmt = $pdo->prepare("DELETE FROM mahasiswa WHERE id = ?");
    $stmt->execute([$id]);

    // 3. Jika record berhasil dihapus & ada file fotonya, hapus file fisik
    if ($stmt->rowCount() > 0 && $foto_file) {
        $file_path = "assets/uploads/" . $foto_file;
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }

    header("Location: index.php?status=sukses_hapus");
    exit;
} catch (PDOException $e) {
    // Sebaiknya log error ini di sistem production
    die("Error: Gagal menghapus data. " . $e->getMessage());
}
?>