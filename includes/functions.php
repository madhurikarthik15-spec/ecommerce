<?php
// Sanitize input
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Show alert message
function showAlert($message, $type = 'success') {
    return "{$message}";
}

// Generate slug from string
function generateSlug($string) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string), '-'));
    return $slug;
}

// Generate unique order number
function generateOrderNumber() {
    return 'ORD-' . strtoupper(uniqid());
}

// Upload image
function uploadImage($file, $folder = 'products') {
    $upload_path = UPLOAD_PATH . $folder . '/';
    $upload_url = UPLOAD_URL . $folder . '/';
    
    if (!file_exists($upload_path)) {
        mkdir($upload_path, 0777, true);
    }
    
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($file_extension, $allowed_types)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }
    
    if ($file['size'] > 5000000) {
        return ['success' => false, 'message' => 'File too large (max 5MB)'];
    }
    
    $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
    $target_file = $upload_path . $new_filename;
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return ['success' => true, 'filename' => $new_filename, 'url' => $upload_url . $new_filename];
    }
    
    return ['success' => false, 'message' => 'Upload failed'];
}

// Format price
function formatPrice($price) {
    return CURRENCY_SYMBOL . number_format($price, 2);
}

// Calculate discount percentage
function calculateDiscountPercentage($original, $sale) {
    if ($original <= 0) return 0;
    return round((($original - $sale) / $original) * 100);
}

// Time ago function
function timeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    
    if ($diff < 60) return $diff . ' seconds ago';
    if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    
    return date('M d, Y', $time);
}

// Pagination
function paginate($total_items, $items_per_page, $current_page) {
    $total_pages = ceil($total_items / $items_per_page);
    $offset = ($current_page - 1) * $items_per_page;
    
    return [
        'total_pages' => $total_pages,
        'current_page' => $current_page,
        'offset' => $offset,
        'limit' => $items_per_page
    ];
}

// Get setting value
function getSetting($key) {
    global $conn;
    $stmt = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch();
    return $result['setting_value'] ?? null;
}

// Update setting
function updateSetting($key, $value) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) 
                           ON DUPLICATE KEY UPDATE setting_value = ?");
    return $stmt->execute([$key, $value, $value]);
}

// Send email (basic implementation)
function sendEmail($to, $subject, $message) {
    $headers = "From: " . getSetting('site_email') . "\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    return mail($to, $subject, $message, $headers);
}

// Check stock availability
function checkStock($product_id, $quantity = 1) {
    global $conn;
    $stmt = $conn->prepare("SELECT stock_quantity FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    return $product && $product['stock_quantity'] >= $quantity;
}
?>