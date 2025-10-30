<?php
// Pengaturan database
$host = 'localhost';
$dbname = 'db_bimbingan_belajar';
$user = 'root'; // User default Laragon
$pass = '';     // Password default Laragon

// DSN (Data Source Name)
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

// Opsi PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Menampilkan error sebagai exception
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Mengembalikan data sebagai associative array
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Menggunakan native prepared statements
];

try {
    // Buat instance PDO
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Tampilkan pesan error yang informatif (bukan stack trace)
    die("Koneksi database gagal: " . $e->getMessage());
}

// Selalu mulai session di awal (untuk pesan flash)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}