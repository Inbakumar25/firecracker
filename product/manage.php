<?php
session_start();
include '../db.php';

if (!isset($_SESSION['owner_email'])) {
    die("Unauthorized access");
}

$email = $_SESSION['owner_email'];

// Handle status toggle
if (isset($_POST['toggle_status'])) {
    $pid = $_POST['product_id'];
    $new_status = $_POST['new_status'];
    $conn->query("UPDATE products SET status = '$new_status' WHERE id = $pid");
    header("Location: manage.php");
    exit;
}

// Fetch products
$res = $conn->query("SELECT * FROM products WHERE owner_email='$email'");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    img.thumb {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
  </style>
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-body">
      <h2 class="text-center mb-4 text-primary">📦 Your Products</h2>
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
          <tr>
            <th>Product</th>
            <th>Price (₹)</th>
            <th>Available</th>
            <th>Image</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $res->fetch_assoc()) {
              $pid = $row['id'];
              // Fetch 1 image from product_images
              $img_q = $conn->query("SELECT * FROM product_images WHERE product_id = $pid LIMIT 1");
              $img = $img_q->fetch_assoc();
              $img_path = $img ? '../' . $img['image_path'] : '../assets/img/no-image.png';
          ?>
          <tr>
            <td><?= htmlspecialchars($row['product_name']) ?></td>
            <td><?= $row['price'] ?></td>
            <td><?= $row['availability'] ?></td>
            <td><img src="<?= $img_path ?>" class="thumb"></td>
            <td>
              <form method="post" style="display:inline;">
                <input type="hidden" name="product_id" value="<?= $pid ?>">
                <input type="hidden" name="new_status" value="<?= $row['status'] === 'Active' ? 'Inactive' : 'Active' ?>">
                <button type="submit" name="toggle_status"
                        class="btn btn-sm <?= $row['status'] === 'Active' ? 'btn-success' : 'btn-warning' ?>">
                  <?= $row['status'] ?>
                </button>
              </form>
            </td>
            <td>
              <a href="edit_owner.php?id=<?= $pid ?>" class="btn btn-sm btn-primary me-1">✏️ Edit</a>
              <a href="delete_owner.php?id=<?= $pid ?>" class="btn btn-sm btn-danger"
                 onclick="return confirm('Are you sure to delete this product?')">🗑 Delete</a>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>

      <div class="text-center mt-4">
        <a href="/firecracker_app/index.php" class="btn btn-outline-secondary">⬅️ Back to Home</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>
