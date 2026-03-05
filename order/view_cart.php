<?php
session_start();

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Remove item from cart
if (isset($_GET['remove'])) {
    $removeId = $_GET['remove'];
    unset($_SESSION['cart'][$removeId]);
    header("Location: view_cart.php");
    exit;
}

// Update quantity
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        $_SESSION['cart'][$id]['quantity'] = max(1, intval($qty));
    }
    header("Location: view_cart.php");
    exit;
}

// Total amount
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🛒 Your Cart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <h2 class="text-center text-primary mb-4">🛒 Your Shopping Cart</h2>

  <?php if (empty($_SESSION['cart'])): ?>
    <div class="alert alert-info text-center">Your cart is empty.</div>
  <?php else: ?>
    <form method="post">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Product</th>
            <th>Price (₹)</th>
            <th>Quantity</th>
            <th>Total (₹)</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; foreach ($_SESSION['cart'] as $id => $item): ?>
            <tr>
              <td><?= $i++ ?></td>
              <td><?= htmlspecialchars($item['product_name']) ?></td>
              <td><?= $item['price'] ?></td>
              <td>
                <input type="number" name="quantities[<?= $id ?>]" value="<?= $item['quantity'] ?>" min="1" class="form-control">
              </td>
              <td><?= $item['price'] * $item['quantity'] ?></td>
              <td><a href="?remove=<?= $id ?>" class="btn btn-danger btn-sm">🗑️ Remove</a></td>
              <td>
                <a href="/firecracker_app/order/customer_login.php" class="btn btn-success btn-sm"> 🛒 Order Now</a>
              </td>

            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <div class="d-flex justify-content-between">
        <h4>Total: ₹<?= $total ?></h4>
        <div>
          <button type="submit" name="update" class="btn btn-warning">🔁 Update Cart</button>
          <a href="../index.php" class="btn btn-secondary">⬅️ Back to Home</a>
        </div>
      </div>
    </form>
  <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
