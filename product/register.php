<?php include '../db.php'; ?> 
<!DOCTYPE html>
<html>
<head>
  <title>Add Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-body">
      <h2 class="text-center mb-4">Add Product</h2>
      <form method="post" enctype="multipart/form-data">  <!-- Important for image uploads -->
        <div class="mb-3">
          <input type="text" name="shop_name" class="form-control" placeholder="Shop Name" required>
        </div>
        <div class="mb-3">
          <input type="text" name="product_name" class="form-control" placeholder="Product Name" required>
        </div>
        <div class="mb-3">
           <input type="file" name="images[]" multiple required>
        </div>
        <div class="mb-3">
          <input type="number" name="availability" class="form-control" placeholder="Available Count" required>
        </div>
        <div class="mb-3">
          <input type="number" name="price" class="form-control" placeholder="Price" required>
        </div>
        <div class="mb-3">
          <input type="email" name="owner_email" class="form-control" placeholder="Owner Email" required>
        </div>
        <div class="d-grid">
          <input type="submit" name="submit" value="Add Product" class="btn btn-primary">
        </div>
        <div class="mt-4 text-center">
          <a href="/firecracker_app/index.php" class="btn btn-outline-secondary">⬅️ Back to Home</a>
        </div>
      </form>

      <div class="mt-3">
        <?php
      if (isset($_POST['submit'])) {
    $shop = $_POST['shop_name'];
    $pname = $_POST['product_name'];
    $qty = $_POST['availability'];
    $price = $_POST['price'];
    $email = $_POST['owner_email'];

    // Insert into products table (without image_url)
    $insertProduct = "INSERT INTO products (shop_name, product_name, availability, price, owner_email)
                      VALUES ('$shop', '$pname', $qty, $price, '$email')";
    
    if ($conn->query($insertProduct)) {
        $product_id = $conn->insert_id;

        $upload_dir = '../uploads/';
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        $all_uploaded = true;

        foreach ($_FILES['images']['tmp_name'] as $index => $tmp_name) {
            $file_name = basename($_FILES['images']['name'][$index]);
            $image_type = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (!in_array($image_type, $allowed_types)) {
                echo "<div class='alert alert-danger'>❌ Invalid image format: $file_name</div>";
                $all_uploaded = false;
                continue;
            }

            $new_file_name = time() . "_" . $file_name;
            $target_path = $upload_dir . $new_file_name;
            $image_url = 'uploads/' . $new_file_name;

            if (move_uploaded_file($tmp_name, $target_path)) {
                // Store image URL in product_images table
                $conn->query("INSERT INTO product_images (product_id, image_path) VALUES ('$product_id', '$image_url')");
            } else {
                echo "<div class='alert alert-danger'>❌ Failed to upload $file_name</div>";
                $all_uploaded = false;
            }
        }

        if ($all_uploaded) {
            echo "<div class='alert alert-success'>✅ Product and all images uploaded successfully.</div>";
        } else {
            echo "<div class='alert alert-warning'>⚠️ Product added, but some images failed to upload.</div>";
        }

    } else {
        echo "<div class='alert alert-danger'>❌ DB Error: " . $conn->error . "</div>";
    }
}
        ?>
      </div>
    </div>
  </div>
</div>

</body>
</html>
