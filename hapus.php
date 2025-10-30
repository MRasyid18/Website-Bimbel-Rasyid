<?php
require_once 'config.php';
require_once 'auth_check.php';
// Validasi ID
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    $_SESSION['message'] = "ID siswa tidak valid.";
    $_SESSION['msg_type'] = "danger";
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

try {
    // Prepared Statement untuk DELETE
    $sql = "DELETE FROM siswa WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    $_SESSION['message'] = "Data siswa berhasil dihapus!";
    $_SESSION['msg_type'] = "success";

} catch (PDOException $e) {
    $_SESSION['message'] = "Gagal menghapus data: " . $e->getMessage();
    $_SESSION['msg_type'] = "danger";
}

header("Location: index.php");
exit;
?>