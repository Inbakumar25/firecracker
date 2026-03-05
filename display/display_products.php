<?php
include '../db.php';
session_start();

$shop = $_GET['shop'] ?? '';
$shop = $conn->real_escape_string($shop);

// Fetch only active products from this shop
$res = $conn->query("SELECT * FROM products WHERE shop_name='$shop' AND status='Active'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products in <?= htmlspecialchars($shop) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
  .carousel-control-prev-icon, .carousel-control-next-icon { filter: invert(1); }
</style>
</head>
<body class="bg-light">
<div class="container py-4">

  <div class="text-end mb-3">
    <a href="../order/view_cart.php" class="btn btn-primary">
      🛒 View Cart (<?= count($_SESSION['cart'] ?? []) ?>)
    </a>
  </div>

  <h2 class="text-center text-primary mb-4">Products in <?= htmlspecialchars($shop) ?></h2>
  <div class="row row-cols-1 row-cols-md-3 g-4">
    <?php while ($row = $res->fetch_assoc()): ?>
      <?php
        $pid = $row['id'];
        $img_q = $conn->query("SELECT * FROM product_images WHERE product_id = $pid");
      ?>
      <div class="col">
        <div class="card h-100 shadow-sm">

          <!-- Image Carousel -->
          <?php if ($img_q->num_rows > 0): ?>
            <div id="carousel<?= $pid ?>" class="carousel slide" data-bs-ride="false">
              <div class="carousel-inner">
                <?php
                  $first = true;
                  while ($img = $img_q->fetch_assoc()):
                ?>
                  <div class="carousel-item <?= $first ? 'active' : '' ?>">
                    <img src="../<?= $img['image_path'] ?>" class="d-block w-100" style="height: 200px; object-fit: cover;">
                  </div>
                <?php
                  $first = false;
                  endwhile;
                ?>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#carousel<?= $pid ?>" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#carousel<?= $pid ?>" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
              </button>
            </div>
          <?php else: ?>
            <img src="../assets/img/no-image.png" class="card-img-top" style="height: 200px; object-fit: cover;">
          <?php endif; ?>

          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($row['product_name']) ?></h5>
            <p class="card-text">
              Price: ₹<?= $row['price'] ?><br>
              Available: <?= $row['availability'] ?>
            </p>
            <form method="post" action="../order/add_to_cart.php">
              <input type="hidden" name="product_id" value="<?= $pid ?>">
              <input type="hidden" name="product_name" value="<?= htmlspecialchars($row['product_name']) ?>">
              <input type="hidden" name="price" value="<?= $row['price'] ?>">
              <input type="number" name="quantity" value="1" min="1" max="<?= $row['availability'] ?>" class="form-control mb-2">
              <button type="submit" class="btn btn-success w-100">🛒 Add to Cart</button>
            </form>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <div class="mt-4 text-center">
    <a href="../index.php" class="btn btn-outline-secondary">⬅️ Back to Home</a>
  </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
