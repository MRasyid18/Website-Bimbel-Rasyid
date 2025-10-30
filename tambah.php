<?php
require_once 'config.php';
require_once 'auth_check.php'; // <-- PENJAGA LOGIN
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa Baru</title>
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

        <h2>Tambah Siswa Baru</h2>
        
        <form action="proses_tambah.php" method="POST">
            <div>
                <label for="nama">Nama:</label>
                <input type="text" id="nama" name="nama" required>
            </div>
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div>
                <label for="telepon">Telepon:</label>
                <input type="text" id="telepon" name="telepon">
            </div>
            <div>
                <label for="alamat">Alamat:</label>
                <textarea id="alamat" name="alamat"></textarea>
            </div>
            
            <div style="flex-direction: row; gap: 10px; margin-top: 10px;">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>

    </div> </body>
</html>