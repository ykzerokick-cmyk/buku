<?php
require_once '../includes/auth.php';
require_once '../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM tamu WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        $_SESSION['msg'] = "Data tamu berhasil dihapus!";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['msg'] = "Gagal menghapus data!";
        $_SESSION['msg_type'] = "danger";
    }
} else {
    $_SESSION['msg'] = "ID tidak valid!";
    $_SESSION['msg_type'] = "danger";
}

header("Location: list.php");
exit;
