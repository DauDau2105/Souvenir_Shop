<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../../config/database.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    $stmt = $conn->prepare('DELETE FROM categories WHERE id=?');
    $stmt->execute([$id]);
    header('Location: index.php?msg=Delete successful');
    exit();
}
header('Location: index.php?msg=Invalid ID');
