<?php
include '../db.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delete Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <?php
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $res = $conn->query("SELECT * FROM customer WHERE email='$email' AND password='$password'");

        if ($res->num_rows == 1) {
          $conn->query("DELETE FROM orders WHERE customer_email = '$email'");
          echo "<div class='alert alert-success'>All your orders have been deleted.</div>";
        } else {
          echo "<div class='alert alert-danger'>Invalid login details.</div>";
        }
      }
      ?>

      <form method="POST" class="card p-4 mt-4 shadow">
        <h4 class="text-danger mb-3">Delete My Orders</h4>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-danger w-100">Delete Orders</button>
        <div class="mt-4 text-center">
          <a href="/firecracker_app/index.php" class="btn btn-outline-secondary">⬅️ Back to Home</a>
        </div>
      </form>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
