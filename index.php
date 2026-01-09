<?php
require_once 'config/config.php';
require_once 'includes/db.php';
require_once 'includes/session.php';
require_once 'includes/functions.php';

// Get featured products
$featured_products = $conn->query("SELECT * FROM products WHERE is_featured = 1 AND status = 'active' LIMIT 8")->fetchAll();

// Get categories
$categories = $conn->query("SELECT * FROM categories WHERE status = 'active' LIMIT 6")->fetchAll();

// Get latest products
$latest_products = $conn->query("SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC LIMIT 8")->fetchAll();
?>
