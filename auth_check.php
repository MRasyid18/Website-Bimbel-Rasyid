<?php
// File ini dipanggil setelah config.php (yang sudah memulai session)

// Jika session user_id tidak ada (belum login)
if (!isset($_SESSION['user_id'])) {
    // Simpan pesan untuk ditampilkan di halaman login
    $_SESSION['message'] = "Anda harus login untuk mengakses halaman ini.";
    $_SESSION['msg_type'] = "danger";
    
    // Redirect ke halaman login
    header("Location: login.php");
    exit; // Pastikan script berhenti di sini
}

// Jika lolos, simpan nama user untuk ditampilkan di header
$current_user_name = $_SESSION['user_nama_lengkap'];
?>