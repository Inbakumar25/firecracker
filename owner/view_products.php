<?php
session_start();
include '../db.php';

// Check if owner is logged in (you should set session in login.php)
if (!isset($_SESSION['owner_email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['owner_email'];
 
// Get owner's shop ID
$owner_q = $conn->query("SELECT * FROM owner WHERE email='$email'");
$owner = $owner_q->fetch_assoc();
$shop_id = $owner['id'];

// Get all products for this owner
$product_q = $conn->query("SELECT * FROM product WHERE shop_id = $shop_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3 class="mb-4">📦 Your Products</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Product Name</th>
                <th>Price</th>
                <th>Status</th>
                <th>Toggle</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $product_q->fetch_assoc()) {
                $status = $row['is_active'] ? 'Active' : 'Inactive';
                $toggleLabel = $row['is_active'] ? 'Deactivate' : 'Activate';
                $btnClass = $row['is_active'] ? 'btn-danger' : 'btn-success';
                ?>
                <tr>
                    <td><?= htmlspecialchars($row['product_name']) ?></td>
                    <td>₹<?= htmlspecialchars($row['price']) ?></td>
                    <td><?= $status ?></td>
                    <td>
                        <a href="toggle_status.php?id=<?= $row['id'] ?>&status=<?= $row['is_active'] ?>" class="btn <?= $btnClass ?> btn-sm"><?= $toggleLabel ?></a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <a href="logout.php" class="btn btn-warning">Logout</a>
</div>
</body>
</html>
