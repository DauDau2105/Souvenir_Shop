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
    try {
        // Delete user
        $stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $_SESSION['success_message'] = "User deleted successfully!";
    } catch (PDOException $e) {
        // 23000 is the SQLSTATE for integrity constraint violation
        if ($e->getCode() == 23000) {
            $_SESSION['error_message'] = "Cannot delete user: This user has existing orders or related data.";
        } else {
            $_SESSION['error_message'] = "Error deleting user: " . $e->getMessage();
        }
    }
    header('Location: index.php');
    exit();
} else {
    header('Location: index.php');
    exit();
}
