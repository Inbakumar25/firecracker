<?php include '../db.php'; session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4">
                <h2 class="text-center text-primary mb-4">Customer Login or Register</h2>
                <form method="post">
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <div class="d-grid">
                        <input type="submit" name="login" value="Login/Register" class="btn btn-success">
                    </div>
                    <div class="mt-4 text-center">
                        <a href="/firecracker_app/index.php" class="btn btn-outline-secondary">⬅️ Back to Home</a>
                    </div>
                </form>
                <div class="mt-3 text-danger text-center">
                    <?php
                    if (isset($_POST['login'])) {
                        $name = $_POST['name'];
                        $email = $_POST['email'];
                        $password = $_POST['password'];

                        $res = $conn->query("SELECT * FROM customers WHERE email='$email'");
                        if ($res->num_rows > 0) {
                            $row = $res->fetch_assoc();
                            if (password_verify($password, $row['password'])) {
                                $_SESSION['customer_name'] = $row['name'];
                                $_SESSION['customer_email'] = $email;
                                header("Location: register.php");
                            } else echo "Wrong Password";
                        } else {
                            $hashed = password_hash($password, PASSWORD_DEFAULT);
                            $conn->query("INSERT INTO customers (name, email, password) VALUES ('$name', '$email', '$hashed')");
                            $_SESSION['customer_name'] = $name;
                            $_SESSION['customer_email'] = $email;
                            header("Location: register.php");
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
