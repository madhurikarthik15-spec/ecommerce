<?php
require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/session.php';
require_once '../includes/functions.php';

requireAdminLogin();
checkSessionTimeout();

$admin = getCurrentAdmin();

// Get statistics
$total_products = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_categories = $conn->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$total_brands = $conn->query("SELECT COUNT(*) FROM brands")->fetchColumn();
$total_orders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_customers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();

$total_revenue = $conn->query("SELECT SUM(grand_total) FROM orders WHERE payment_status = 'paid'")->fetchColumn() ?? 0;
$pending_orders = $conn->query("SELECT COUNT(*) FROM orders WHERE order_status = 'pending'")->fetchColumn();

// Get recent orders
$recent_orders = $conn->query("SELECT o.*, u.username, u.email 
                               FROM orders o 
                               JOIN users u ON o.user_id = u.id 
                               ORDER BY o.created_at DESC 
                               LIMIT 10")->fetchAll();
?>


<!-- HTML and Dashboard Layout -->
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Basic Styling (you can move to CSS file later) -->
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f8;
        }
        .header {
            background: #222;
            color: #fff;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header a {
            color: #fff;
            text-decoration: none;
        }
        .container {
            padding: 20px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2px;
            margin-bottom: 30px;
        }
        .card {
            background: #fff;
            padding: 20px;
            border-radius: 6px;
            box-shadow: 0 0 8px rgba(0,0,0,0.08);
        }
        .card h3 {
            margin: 0;
            font-size: 16px;
            color: #555;
        }
        .card p {
            font-size: 24px;
            margin: 10px 0 0;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        table th, table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        table th {
            background: #f1f1f1;
        }
        .status-pending {
            color: orange;
            font-weight: bold;
        }
        .status-paid {
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <h2>Admin Dashboard</h2>
    <div>
        Welcome, <strong><?= htmlspecialchars($admin['username']) ?></strong> |
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <!-- Statistics -->
    <div class="stats">
        <div class="card">
            <h3>Total Products</h3>
            <p><?= $total_products ?></p>
        </div>
        <div class="card">
            <h3>Total Categories</h3>
            <p><?= $total_categories ?></p>
        </div>
        <div class="card">
            <h3>Total Brands</h3>
            <p><?= $total_brands ?></p>
        </div>
        <div class="card">
            <h3>Total Orders</h3>
            <p><?= $total_orders ?></p>
        </div>
        <div class="card">
            <h3>Total Customers</h3>
            <p><?= $total_customers ?></p>
        </div>
        <div class="card">
            <h3>Total Revenue</h3>
            <p>₹<?= number_format($total_revenue, 2) ?></p>
        </div>
        <div class="card">
            <h3>Pending Orders</h3>
            <p><?= $pending_orders ?></p>
        </div>
    </div>

    <!-- Recent Orders -->
    <h3>Recent Orders</h3>
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($recent_orders)): ?>
                <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td><?= htmlspecialchars($order['username']) ?></td>
                        <td><?= htmlspecialchars($order['email']) ?></td>
                        <td>₹<?= number_format($order['grand_total'], 2) ?></td>
                        <td class="<?= $order['payment_status'] === 'paid' ? 'status-paid' : 'status-pending' ?>">
                            <?= ucfirst($order['payment_status']) ?>
                        </td>
                        <td><?= ucfirst($order['order_status']) ?></td>
                        <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">No recent orders found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>

