<?php
require_once 'config.php'; // Mulai session dan koneksi PDO
require_once 'auth_check.php'; // <-- PENJAGA LOGIN 
// Hanya proses jika metodenya POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Validasi Sisi Server & Sanitasi Sederhana
    $nama = trim($_POST['nama']);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $telepon = trim($_POST['telepon']);
    $alamat = trim($_POST['alamat']);

    $errors = [];

    // Validasi dasar
    if (empty($nama)) {
        $errors[] = "Nama wajib diisi.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email tidak valid.";
    }

    if (empty($errors)) {
        try {
            // 2. Mencegah SQL Injection dengan Prepared Statements
            $sql = "INSERT INTO siswa (nama, email, telepon, alamat) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            
            // 3. Eksekusi query
            $stmt->execute([$nama, $email, $telepon, $alamat]);

            // 4. Set pesan sukses (Flash Message)
            $_SESSION['message'] = "Data siswa berhasil ditambahkan!";
            $_SESSION['msg_type'] = "success";

        } catch (PDOException $e) {
            // Tangani error (misal: email duplikat)
            $_SESSION['message'] = "Gagal menambahkan data: " . $e->getMessage();
            $_SESSION['msg_type'] = "danger";
        }
    } else {
        // Jika ada error validasi
        $_SESSION['message'] = implode("<br>", $errors);
        $_SESSION['msg_type'] = "danger";
    }

    // 5. Redirect kembali ke index.php
    header("Location: index.php");
    exit;
}
?>