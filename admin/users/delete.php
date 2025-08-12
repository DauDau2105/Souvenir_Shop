<?php
// admin/users/delete.php - Delete user
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../../config/database.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    // Xóa user
    $stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: index.php?deleted=1');
    exit();
} else {
    header('Location: index.php?error=1');
    exit();
}
