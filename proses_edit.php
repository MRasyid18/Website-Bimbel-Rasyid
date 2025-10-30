<?php
require_once 'config.php';
require_once 'auth_check.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Ambil data (termasuk ID)
    $id = $_POST['id'];
    $nama = trim($_POST['nama']);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $telepon = trim($_POST['telepon']);
    $alamat = trim($_POST['alamat']);

    // 2. Validasi (Sama seperti tambah)
    $errors = [];
    if (empty($nama)) $errors[] = "Nama wajib diisi.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid.";
    if (empty($id) || !ctype_digit($id)) $errors[] = "ID tidak valid.";

    if (empty($errors)) {
        try {
            // 3. Query UPDATE dengan Prepared Statements
            $sql = "UPDATE siswa SET nama = ?, email = ?, telepon = ?, alamat = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nama, $email, $telepon, $alamat, $id]);

            $_SESSION['message'] = "Data siswa berhasil diperbarui!";
            $_SESSION['msg_type'] = "success";

        } catch (PDOException $e) {
            $_SESSION['message'] = "Gagal memperbarui data: " . $e->getMessage();
            $_SESSION['msg_type'] = "danger";
        }
    } else {
        $_SESSION['message'] = implode("<br>", $errors);
        $_SESSION['msg_type'] = "danger";
    }

    // 4. Redirect kembali
    header("Location: index.php");
    exit;
}
?>