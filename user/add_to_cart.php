<?php
session_start();
require_once 'config/config.php';
require_once 'includes/db.php';

$product_id = $_POST['product_id'] ?? null;

if (!$product_id) {
    header("Location: products.php");
    exit;
}

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// If product already in cart → increase quantity
if (isset($_SESSION['cart'][$product_id])) {
    $_SESSION['cart'][$product_id]['qty']++;
} else {

    // Fetch product details
    $stmt = $conn->prepare("SELECT id, name, price, image_path FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if ($product) {
        $_SESSION['cart'][$product_id] = [
            'id'    => $product['id'],
            'name'  => $product['name'],
            'price' => $product['price'],
            'image' => $product['image_path'],
            'qty'   => 1
        ];
    }
}

// Update cart count
$_SESSION['cart_count'] = array_sum(array_column($_SESSION['cart'], 'qty'));

header("Location: products.php");
exit;
