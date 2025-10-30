<?php
require_once 'config.php';
require_once 'auth_check.php'; // <-- PENJAGA LOGIN

// Validasi ID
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
    <title>Edit Siswa</title>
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

        <h2>Edit Siswa: <?= e($s['nama']); ?></h2>
        
        <form action="proses_edit.php" method="POST">
            <input type="hidden" name="id" value="<?= $s['id']; ?>">
            
            <div>
                <label for="nama">Nama:</label>
                <input type="text" id="nama" name="nama" value="<?= e($s['nama']); ?>" required>
            </div>
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?= e($s['email']); ?>" required>
            </div>
            <div>
                <label for="telepon">Telepon:</label>
                <input type="text" id="telepon" name="telepon" value="<?= e($s['telepon']); ?>">
            </div>
            <div>
                <label for="alamat">Alamat:</label>
                <textarea id="alamat" name="alamat"><?= e($s['alamat']); ?></textarea>
            </div>
            
            <div style="flex-direction: row; gap: 10px; margin-top: 10px;">
                <button type="submit" class="btn btn-primary">Update Data</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>

    </div> </body>
</html>