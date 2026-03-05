<?php
include '../db.php';
session_start();

if (!isset($_SESSION['owner_email'])) {
    die("Unauthorized access");
}

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM products WHERE id = $id");
$product = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $availability = $_POST['availability'];

    $conn->query("UPDATE products SET product_name='$name', price='$price', availability='$availability', updated_at=NOW() WHERE id=$id");

    header("Location: manage.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-body">
      <h2 class="mb-4">Edit Product</h2>
      <form method="post" enctype="multipart/form-data" class="mt-4">
  <div class="mb-3">
    <input type="text" name="shop_name" class="form-control" placeholder="Shop Name" value="<?= htmlspecialchars($product['shop_name']) ?>" required>
  </div>
  <div class="mb-3">
    <input type="text" name="product_name" class="form-control" placeholder="Product Name" value="<?= htmlspecialchars($product['product_name']) ?>" required>
  </div>
  <div class="mb-3">
    <label for="formFile" class="form-label">Choose Files</label>
    <input class="form-control" type="file" name="images[]" id="formFile" multiple>
  </div>
  <div class="mb-3">
    <input type="number" name="availability" class="form-control" placeholder="Available Count" value="<?= $product['availability'] ?>" required>
  </div>
  <div class="mb-3">
    <input type="number" name="price" class="form-control" placeholder="Price" value="<?= $product['price'] ?>" required>
  </div>
  <div class="mb-3">
    <input type="email" name="owner_email" class="form-control" placeholder="Owner Email" value="<?= htmlspecialchars($product['owner_email']) ?>" required>
  </div>
  <div class="d-grid gap-2 d-md-flex justify-content-md-start">
    <button type="submit" class="btn btn-primary me-md-2">✅ Update Product</button>
    <a href="manage.php" class="btn btn-outline-secondary">⬅️ Cancel</a>
  </div>
</form>

    </div>
  </div>
</div>

</body>
</html>
