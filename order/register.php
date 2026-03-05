<?php include '../db.php'; session_start();
if (!isset($_SESSION['customer_email'])) { die("Login first."); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Place Order</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script>
function fetchProducts(shop) {
    const xhttp = new XMLHttpRequest();
    xhttp.onload = function() {
        document.getElementById("products").innerHTML = this.responseText;
        calculateTotal();
    }
    xhttp.open("GET", "fetch_products.php?shop=" + shop);
    xhttp.send();
}
function validateOrderForm() {
    const checkboxes = document.querySelectorAll("input[name='products[]']:checked");

    for (let cb of checkboxes) {
        let pid = cb.value;
        let qtyInput = document.querySelector(`input[name='quantities[${pid}]']`);
        let quantity = parseInt(qtyInput.value);
        let maxQty = parseInt(qtyInput.max);

        if (quantity > maxQty) {
            alert(`Error: Quantity entered for Product ID ${pid} exceeds available stock (${maxQty}).`);
            return false;
        }
    }
    return true;
}
function calculateTotal() {
    let total = 0;
    document.querySelectorAll(".product-check").forEach((cb) => {
        if (cb.checked) {
            const price = parseFloat(cb.dataset.price);
            const pid = cb.value;
            const qtyInput = document.querySelector("input[name='quantity[" + pid + "]']");
            const qty = parseInt(qtyInput.value) || 1;
            total += price * qty;
        }
    });
    document.getElementById("total_price").value = total.toFixed(2);
}
</script>
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-8">

      <div class="card p-4 shadow">
        <h3 class="mb-4 text-primary">🧨 Place Your Firecracker Order</h3>
        
        <form method="POST" onsubmit="return validateOrderForm();">
          <div class="mb-3">
            <label class="form-label">Customer Name</label>
            <input type="text" class="form-control" value="<?= $_SESSION['customer_name'] ?>" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label">Select Shop</label>
            <select name="shop_name" class="form-select" onchange="fetchProducts(this.value)" required>
              <option value="">Select Shop</option>
              <?php
              $res = $conn->query("SELECT DISTINCT shop_name FROM products");
              while ($row = $res->fetch_assoc()) echo "<option value='{$row['shop_name']}'>{$row['shop_name']}</option>";
              ?>
            </select>
          </div>

          <div id="products" class="mb-3"></div>

          <div class="mb-3">
            <label class="form-label">Total Price</label>
            <input type="text" name="total_price" id="total_price" class="form-control" readonly>
          </div>

          <button type="submit" name="submit" class="btn btn-success w-100">Place Order</button>

          <div class="mt-4 text-center">
            <a href="/firecracker_app/index.php" class="btn btn-outline-secondary">⬅️ Back to Home</a>
          </div>
        </form>
    <?php
      if (isset($_POST['submit'])) {
       $shop = $_POST['shop_name'];
       $products = $_POST['products'] ?? []; // avoid undefined index
       $quantities = $_POST['quantities'] ?? []; // avoid undefined index
       $customer = $_SESSION['customer_name'];
       $email = $_SESSION['customer_email'];
       $total = $_POST['total_price'];

       $hasStockIssue = false;

       foreach ($products as $pid) {
         $qty = isset($quantities[$pid]) ? (int)$quantities[$pid] : 1;

        // Check stock before updating
        $stockCheck = $conn->query("SELECT availability FROM products WHERE id = $pid");
        $stockRow = $stockCheck->fetch_assoc();
        $available = (int)$stockRow['availability'];

        if ($qty > $available) {
            echo "<div class='alert alert-danger'>Error: Quantity for product ID $pid exceeds available stock ($available).</div>";
            $hasStockIssue = true;
        }
    }

    if (!$hasStockIssue) {
        foreach ($products as $pid) {
            $qty = isset($quantities[$pid]) ? (int)$quantities[$pid] : 1;
            $conn->query("UPDATE products SET availability = availability - $qty WHERE id=$pid");
        }

        $plist = implode(",", $products);
        $total_items = array_sum($quantities);

        $conn->query("INSERT INTO orders (customer_name, shop_name, products, number, total_price, customer_email)
                      VALUES ('$customer', '$shop', '$plist', $total_items, $total, '$email')");

        echo "<div class='alert alert-success mt-3'>Order Placed Successfully!</div>";
    }
}
?>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
