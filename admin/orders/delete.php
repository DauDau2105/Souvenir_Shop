<?php
// admin/orders/delete.php - Delete order
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../../config/database.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    try {
        // Start transaction
        $conn->beginTransaction();
        
        // Delete order items
        $stmtItems = $conn->prepare('DELETE FROM order_items WHERE order_id = ?');
        $stmtItems->execute([$id]);
        
        // Delete order
        $stmtOrder = $conn->prepare('DELETE FROM orders WHERE id = ?');
        $stmtOrder->execute([$id]);
        
        $conn->commit();
        $_SESSION['success_message'] = "Order deleted successfully!";
    } catch (PDOException $e) {
        $conn->rollBack();
        $_SESSION['error_message'] = "Error deleting order: " . $e->getMessage();
    }
} else {
    $_SESSION['error_message'] = "Invalid order ID.";
}

header('Location: index.php');
exit();
