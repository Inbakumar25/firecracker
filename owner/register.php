<?php include '../db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Owner Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card p-4 shadow">
        <h2 class="text-center mb-4">Register as Shop Owner</h2>
        <form method="post">
          <div class="mb-3">
            <input type="text" name="owner_name" placeholder="Owner Name" class="form-control" required>
          </div>
          <div class="mb-3">
            <input type="text" name="shop_name" placeholder="Shop Name" class="form-control" required>
          </div>
          <div class="mb-3">
            <input type="email" name="email" placeholder="Email" class="form-control" required>
          </div>
          <div class="mb-3">
            <input type="password" name="password" placeholder="Password" class="form-control" required>
          </div>
          <div class="mb-3">
            <textarea name="address" placeholder="Address" class="form-control" rows="3" required></textarea>
          </div>
          <input type="submit" name="submit" value="Register" class="btn btn-success w-100">
          <div class="mt-4 text-center">
            <a href="/firecracker_app/index.php" class="btn btn-outline-secondary">⬅️ Back to Home</a>
          </div>
        </form>

        <div class="mt-3">
          <?php
          if (isset($_POST['submit'])) {
              $name = $_POST['owner_name'];
              $shop = $_POST['shop_name'];
              $email = $_POST['email'];
              $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
              $address = $_POST['address'];

              $sql = "INSERT INTO owners (owner_name, shop_name, email, password, address)
                      VALUES ('$name', '$shop', '$email', '$pass', '$address')";

              if ($conn->query($sql)) echo "<div class='alert alert-success'>Registered Successfully!</div>";
              else echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
          }
          ?>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
