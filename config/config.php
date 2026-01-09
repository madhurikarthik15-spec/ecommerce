<?php
define('BASE_URL', '/ecommerce');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ecommerce');

// Site Configuration
define('SITE_URL', 'http://localhost/ecommerce/');
define('SITE_NAME', 'E-Shop');
define('ADMIN_URL', SITE_URL . 'admin/');
define('USER_URL', SITE_URL . 'user/');

// Upload Paths
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/ecommerce/uploads/');
define('PRODUCT_IMAGE_PATH', UPLOAD_PATH . 'products/');
define('CATEGORY_IMAGE_PATH', UPLOAD_PATH . 'categories/');
define('USER_IMAGE_PATH', UPLOAD_PATH . 'users/');

// Upload URLs
define('UPLOAD_URL', SITE_URL . 'uploads/');
define('PRODUCT_IMAGE_URL', UPLOAD_URL . 'products/');
define('CATEGORY_IMAGE_URL', UPLOAD_URL . 'categories/');
define('USER_IMAGE_URL', UPLOAD_URL . 'users/');

// Security
define('SESSION_TIMEOUT', 1800); // 30 minutes

// Pagination
define('PRODUCTS_PER_PAGE', 12);
define('ORDERS_PER_PAGE', 20);

// Currency
define('CURRENCY_SYMBOL', '₹');

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Error Reporting (Disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>