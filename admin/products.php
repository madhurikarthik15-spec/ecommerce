<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';

$products = $conn->query("
    SELECT 
        p.*,
        c.name AS category_name,
        b.brand_name AS brand_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN brands b ON p.brand_id = b.id
    ORDER BY p.id DESC
")->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Products List</h4>
        <a href="product-add.php" class="btn btn-primary">+ Add Product</a>
    </div>

    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Brand</th>
                <th>Price (₹)</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php if ($products) { ?>
            <?php foreach ($products as $product) { ?>
                <tr>
                    <td><?= $product['id'] ?></td>

                    <td>
                        <img src="../<?= $product['image_path'] ?>"
                             style="width:60px; height:60px; object-fit:contain;">
                    </td>

                    <td><?= htmlspecialchars($product['name']) ?></td>

                    <td><?= $product['category_name'] ?? 'N/A' ?></td>

                    <td><?= $product['brand_name'] ?? 'N/A'; ?></td>


                    <td><?= number_format($product['price'], 2) ?></td>

                    <td>
                        <a href="product-edit.php?id=<?= $product['id'] ?>"
                           class="btn btn-sm btn-warning">Edit</a>

                        <a href="product-delete.php?id=<?= $product['id'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Delete this product?')">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="6" class="text-center">No products found</td>
            </tr>
        <?php } ?>
        </tbody>

    </table>
</div>

</body>
</html>
