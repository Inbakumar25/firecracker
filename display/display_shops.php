<?php include '../db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Select Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <h2 class="text-center text-success mb-4">Select Shop</h2>
  <div class="list-group">
    <?php
    $res = $conn->query("SELECT DISTINCT shop_name FROM products");
    while ($r = $res->fetch_assoc()) {
        echo "<a href='display_products.php?shop=" . urlencode($r['shop_name']) . "' class='list-group-item list-group-item-action'>" . $r['shop_name'] . "</a>";
    }
    ?>
  </div>
  <div class="mt-4 text-center">
    <a href="../index.php" class="btn btn-outline-secondary">⬅️ Back to Home</a>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
