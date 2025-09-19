<?php
// config/database.php

// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_kampus'); // Ganti dengan nama database Anda
define('DB_USER', 'root');      // Ganti dengan username database Anda
define('DB_PASS', '');          // Ganti dengan password database Anda
define('DB_CHARSET', 'utf8mb4');

// Opsi untuk koneksi PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// Membuat koneksi PDO
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (\PDOException $e) {
    // Jika koneksi gagal, tampilkan pesan error dan hentikan script
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>