<?php
require_once 'config.php'; // Mulai session dan koneksi PDO

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $_SESSION['message'] = "Username dan password wajib diisi.";
        $_SESSION['msg_type'] = "danger";
        header("Location: login.php");
        exit;
    }

    try {
        // 1. Cari user berdasarkan username
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // 2. Verifikasi user dan password
        if ($user && password_verify($password, $user['password'])) {
            // Sukses! Simpan data user ke session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_username'] = $user['username'];
            $_SESSION['user_nama_lengkap'] = $user['nama_lengkap'];

            // Redirect ke halaman utama
            header("Location: index.php");
            exit;
        } else {
            // Gagal login
            $_SESSION['message'] = "Username atau password salah.";
            $_SESSION['msg_type'] = "danger";
            header("Location: login.php");
            exit;
        }

    } catch (PDOException $e) {
        $_SESSION['message'] = "Error database: " . $e->getMessage();
        $_SESSION['msg_type'] = "danger";
        header("Location: login.php");
        exit;
    }
}
?>