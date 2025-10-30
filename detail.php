<?php
require_once 'config.php';
require_once 'auth_check.php'; // <-- PENJAGA LOGIN

// Validasi ID (sama seperti sebelumnya)
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = $_GET['id'];

// Ambil data (sama seperti sebelumnya)
try {
    $sql = "SELECT * FROM siswa WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $s = $stmt->fetch();
    if (!$s) {
        $_SESSION['message'] = "Data siswa tidak ditemukan.";
        $_SESSION['msg_type'] = "danger";
        header("Location: index.php");
        exit;
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Siswa: <?= e($s['nama']); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"> </head>
<body>
    <div class="container"> <div class="header">
            <h1>Bimbel CRUD</h1>
            <div class="user-info">
                Halo, <strong><?= htmlspecialchars($current_user_name, ENT_QUOTES, 'UTF-8'); ?></strong>
                <a href="logout.php">Logout</a>
            </div>
        </div>
        
        <h2>Detail Siswa</h2>
        
        <div class="detail-view">
            <p><strong>ID:</strong> <?= $s['id']; ?></p>
            <p><strong>Nama:</strong> <?= e($s['nama']); ?></p>
            <p><strong>Email:</strong> <?= e($s['email']); ?></p>
            <p><strong>Telepon:</strong> <?= e($s['telepon']); ?></p>
            <p><strong>Alamat:</strong> <?= nl2br(e($s['alamat'])); // Tampilkan baris baru jika ada di alamat ?></p>
            <p><strong>Tanggal Daftar:</strong> <?= $s['created_at']; ?></p>
        </div>
        
        <div style="margin-top: 20px; display:flex; gap: 10px;">
            <a href="index.php" class="btn btn-secondary">Kembali ke Daftar</a>
            <a href="edit.php?id=<?= $s['id']; ?>" class="btn btn-primary">Edit Siswa Ini</a>
        </div>

    </div> </body>
</html>