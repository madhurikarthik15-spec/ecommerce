<?php
require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/session.php';
require_once '../includes/functions.php';

requireUserLogin();
checkSessionTimeout();

$user = getCurrentUser();

// Get user statistics
$total_orders = $conn->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
$total_orders->execute([$_SESSION['user_id']]);
$order_count = $total_orders->fetchColumn();

$total_spent = $conn->prepare("SELECT SUM(grand_total) FROM orders WHERE user_id = ? AND payment_status = 'paid'");
$total_spent->execute([$_SESSION['user_id']]);
$spent = $total_spent->fetchColumn() ?? 0;

$wishlist_count = getWishlistCount();

// Get recent orders
$recent_orders = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$recent_orders->execute([$_SESSION['user_id']]);
$orders = $recent_orders->fetchAll();
?>
