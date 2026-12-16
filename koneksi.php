<?php
/*
 * koneksi.php - Koneksi ke database MySQL/MariaDB menggunakan PDO.
 * Pengaturan bawaan Laragon: user "root", password kosong.
 */
$dbHost = 'localhost';
$dbName = 'db_nilai_mahasiswa';
$dbUser = 'root';
$dbPass = '';

$pdo     = null;   // objek koneksi (null jika gagal terhubung)
$errorDB = '';     // pesan error koneksi / query

try {
    $pdo = new PDO(
        "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    $errorDB = 'Database belum terhubung. Import file database.sql terlebih dahulu. (' . $e->getMessage() . ')';
}
