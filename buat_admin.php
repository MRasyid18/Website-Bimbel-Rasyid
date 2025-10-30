<?php
require_once 'config.php'; // Panggil koneksi PDO

// --- Atur Admin Anda di Sini ---
$username = 'admin';
$password = 'admin123'; // Password yang ingin Anda gunakan
$nama_lengkap = 'Administrator';
// ------------------------------

// Hash password menggunakan algoritma BCRYPT (Standar PHP)
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

try {
    $sql = "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username, $hashed_password, $nama_lengkap]);

    echo "Admin berhasil dibuat!<br>";
    echo "Username: $username<br>";
    echo "Password: $password<br><br>";
    echo "<b>HARAP HAPUS FILE INI (buat_admin.php) SETELAH SELESAI!</b>";

} catch (PDOException $e) {
    if ($e->errorInfo[1] == 1062) {
        echo "Gagal: Username '$username' sudah ada.";
    } else {
        echo "Gagal membuat admin: " . $e->getMessage();
    }
}
?>