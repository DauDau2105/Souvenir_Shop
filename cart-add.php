<?php
session_start();

require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
// Check if the product exists
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($product) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['qty'] += 1;
        } else {
            $_SESSION['cart'][$product_id] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'thumbnail' => $product['thumbnail'],
                'qty' => 1
            ];
        }
        // Redirect back to original page if set, else to cart page
        if (!empty($_POST['redirect'])) {
            $redirect = filter_var($_POST['redirect'], FILTER_SANITIZE_URL);
            // Add cart=1 to the query string
            $parsed_url = parse_url($redirect);
            $query = isset($parsed_url['query']) ? $parsed_url['query'] : '';
            parse_str($query, $params);
            $params['cart'] = 1;
            $new_query = http_build_query($params);
            $redirect_url = $parsed_url['path'] . ($new_query ? '?' . $new_query : '');
            if (isset($parsed_url['fragment'])) {
                $redirect_url .= '#' . $parsed_url['fragment'];
            }
            header('Location: ' . $redirect_url);
        } else {
            header('Location: cart.php?cart=1');
        }
        exit;
    } else {
        // Product does not exist
        header('Location: index.php');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
