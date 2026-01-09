<?php
require_once '../config/config.php';
require_once '../includes/db.php';

/* SLUG FUNCTION */
function createSlug($string) {
    $string = strtolower(trim($string));
    $string = preg_replace('/[^a-z0-9]+/', '-', $string);
    return trim($string, '-');
}

/* Fetch categories */
$categories = $conn->query(
    "SELECT id, name FROM categories WHERE status = 1"
)->fetchAll();

/* Fetch brands */
$brands = $conn->query(
    "SELECT id, brand_name FROM brands WHERE status = 1"
)->fetchAll();

/* HANDLE FORM SUBMIT */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name        = $_POST['name'];
    $price       = $_POST['price'];
    $category_id = $_POST['category_id'];
    $brand_id    = $_POST['brand_id'];

    // CREATE SLUG
    $slug = createSlug($name);

    // IMAGE UPLOAD
    $imageName  = time() . '_' . $_FILES['image']['name'];
    $uploadPath = '../uploads/' . $imageName;
    move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath);
    $imagePath = '/uploads/' . $imageName;

    // INSERT PRODUCT
    $stmt = $conn->prepare("
        INSERT INTO products
        (name, slug, price, category_id, brand_id, image_path)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $name,
        $slug,
        $price,
        $category_id,
        $brand_id,
        $imagePath
    ]);

    header("Location: products.php");
    exit;
}
?>

<body>
<h2>Add Product</h2>

<form method="POST" enctype="multipart/form-data">

  <div>
    <label>Product Name</label><br>
    <input type="text" name="name" required>
  </div><br>

  <div>
    <label>Price (₹)</label><br>
    <input type="number" name="price" required>
  </div><br>

  <div>
    <label>Category</label><br>
    <select name="category_id" required>
      <option value="">-- Select Category --</option>
      <?php foreach ($categories as $cat) { ?>
        <option value="<?= $cat['id'] ?>">
          <?= $cat['name'] ?>
        </option>
      <?php } ?>
    </select>
  </div><br>

  <div>
    <label>Brand</label><br>
    <select name="brand_id" required>
      <option value="">-- Select Brand --</option>
      <?php foreach ($brands as $brand) { ?>
        <option value="<?= $brand['id'] ?>">
          <?= $brand['brand_name'] ?>
        </option>
      <?php } ?>
    </select>
  </div><br>

  <div>
    <label>Product Image</label><br>
    <input type="file" name="image" required>
  </div><br>

  <button type="submit">Save Product</button>
</form>
</body>
