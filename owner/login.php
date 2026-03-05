<?php include '../db.php'; session_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Owner Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card p-4 shadow">
        <h2 class="text-center mb-4">Owner Login</h2>
        <form method="post">
          <div class="mb-3">
            <input type="email" name="email" placeholder="Email" class="form-control" required>
          </div>
          <div class="mb-3">
            <input type="password" name="password" placeholder="Password" class="form-control" required>
          </div>
          <input type="submit" name="login" value="Login" class="btn btn-primary w-100">
        </form>
        <div class="mt-3 text-center">
          <a href="/firecracker_app/index.php" class="btn btn-outline-secondary">⬅️ Back to Home</a>
        </div>
        <div class="mt-3">
          <?php
          if (isset($_POST['login'])) {
              $email = $_POST['email'];
              $pass = $_POST['password'];

              $res = $conn->query("SELECT * FROM owners WHERE email='$email'");
              if ($res->num_rows == 1) {
                  $row = $res->fetch_assoc();
                  if (password_verify($pass, $row['password'])) {
                      $_SESSION['owner_email'] = $email;
                      header("Location: ../product/manage.php");
                  } else echo "<div class='alert alert-danger mt-2'>Invalid Password.</div>";
              } else echo "<div class='alert alert-warning mt-2'>No such owner found.</div>";
          }
          ?>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
