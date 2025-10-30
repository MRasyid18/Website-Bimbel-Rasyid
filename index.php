<?php
require_once 'config.php'; 
require_once 'auth_check.php'; // <-- PENJAGA LOGIN

// --- Logika PHP (Sama seperti sebelumnya) ---
$limit = 5; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$params = []; 
$sql = "SELECT * FROM siswa";

if (!empty($search)) {
    $sql .= " WHERE nama LIKE ?"; 
    $params[] = "%$search%";
}
$sql .= " ORDER BY created_at DESC";

$count_sql = str_replace("SELECT *", "SELECT COUNT(id)", $sql);
$count_stmt = $pdo->prepare($count_sql);
$count_stmt->execute($params);
$total_results = $count_stmt->fetchColumn();
$total_pages = ceil($total_results / $limit);

$sql .= " LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$siswa = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Siswa</title>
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
        
        <h2>Daftar Siswa</h2>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="message <?= $_SESSION['msg_type']; ?>">
                <?php 
                    echo $_SESSION['message']; 
                    unset($_SESSION['message']);
                    unset($_SESSION['msg_type']);
                ?>
            </div>
        <?php endif; ?>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <a href="tambah.php" class="btn btn-primary">Tambah Siswa Baru</a>
            
            <form method="GET" action="index.php" style="flex-direction: row; gap: 10px; margin-bottom: 0;">
                <input type="text" name="q" placeholder="Cari nama siswa..." 
                       value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>" style="width: 250px;">
                <button type="submit" class="btn btn-secondary">Cari</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($siswa)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">Tidak ada data ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($siswa as $s): ?>
                    <tr>
                        <td><?= $s['id']; ?></td>
                        <td><?= htmlspecialchars($s['nama'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= htmlspecialchars($s['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= htmlspecialchars($s['telepon'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="action-links">
                            <a href="detail.php?id=<?= $s['id']; ?>">Detail</a> |
                            <a href="edit.php?id=<?= $s['id']; ?>" class="edit">Edit</a> |
                            <a href="hapus.php?id=<?= $s['id']; ?>" class="delete" 
                               onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="index.php?page=<?= $i; ?>&q=<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>"
                   class="<?= $i == $page ? 'active' : ''; ?>">
                    <?= $i; ?>
                </a>
            <?php endfor; ?>
        </div>

    </div> </body>
</html>