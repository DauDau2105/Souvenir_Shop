<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../../config/database.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;
if ($id > 0 && $product_id > 0) {
    $stmt = $conn->prepare('SELECT image_url FROM product_images WHERE id=?');
    $stmt->execute([$id]);
    $img = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($img && $img['image_url'] && file_exists('../../assets/images/product-images/' . $img['image_url'])) {
        unlink('../../assets/images/product-images/' . $img['image_url']);
    }
    $conn->prepare('DELETE FROM product_images WHERE id=?')->execute([$id]);
    header('Location: edit.php?id=' . $product_id . '&msg=Delete image successfully');
    exit();
}
header('Location: edit.php?id=' . $product_id . '&msg=Invalid ID');
