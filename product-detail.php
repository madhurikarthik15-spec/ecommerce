<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php'; // ✅ VERY IMPORTANT
require_once __DIR__ . '/includes/header.php';
$category = $_GET['category'] ?? 'all';

$products = $conn->query("SELECT * FROM products")->fetchAll();
?>
<div class="container my-5">

  <div class="swiper mySwiper">
    <div class="swiper-wrapper">

      <?php foreach ($products as $product) { ?>
        <div class="swiper-slide">

          <div class="card text-center shadow-sm"
               style="width:220px; border-radius:12px;">

            <img src="<?= $product['image_path']; ?>"
                 class="card-img-top p-3"
                 style="height:180px; object-fit:contain;">

            <div class="card-body">
              <h6 class="card-title"><?= $product['name']; ?></h6>
              <p class="fw-bold">₹<?= $product['price']; ?></p>

             <form method="POST" action="add_to_cart.php">
    <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
    <input type="hidden" name="product_name" value="<?= $product['name']; ?>">
    <input type="hidden" name="price" value="<?= $product['price']; ?>">
    <input type="hidden" name="image" value="<?= BASE_URL ?>/<?= $product['image_path']; ?>">

    <button class="btn btn-warning btn-sm w-100">
        Add to Cart
    </button>
</form>
            </div>

          </div>

        </div>
      <?php } ?>

    </div>
  </div>

</div>

  <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
  <script>
document.addEventListener("DOMContentLoaded", function () {
  new Swiper(".mySwiper", {
    slidesPerView: 4,
    spaceBetween: 20,
    loop: true,
    grabCursor: true,

    breakpoints: {
      320: { slidesPerView: 1 },
      576: { slidesPerView: 2 },
      768: { slidesPerView: 3 },
      992: { slidesPerView: 4 }
    }
  });
});
</script>


</body>
</html>