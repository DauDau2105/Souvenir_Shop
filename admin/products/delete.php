<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../../config/database.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    // Delete additional images
    $img_stmt = $conn->prepare('SELECT image_url FROM product_images WHERE product_id=?');
    $img_stmt->execute([$id]);
    $imgs = $img_stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($imgs as $img) {
        $img_path = '../../assets/images/product-images/' . $img['image_url'];
        if ($img['image_url'] && file_exists($img_path)) {
            unlink($img_path);
        }
    }
    $conn->prepare('DELETE FROM product_images WHERE product_id=?')->execute([$id]);
    // Delete thumbnail
    $stmt = $conn->prepare('SELECT thumbnail FROM products WHERE id=?');
    $stmt->execute([$id]);
    $thumb = $stmt->fetchColumn();
    if ($thumb && file_exists('../../assets/images/product-images/' . $thumb)) {
        unlink('../../assets/images/product-images/' . $thumb);
    }
    // Delete product
    $conn->prepare('DELETE FROM products WHERE id=?')->execute([$id]);
    header('Location: index.php?msg=The product was deleted');
    exit();
}
header('Location: index.php?msg=Invalid ID');
