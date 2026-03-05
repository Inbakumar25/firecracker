<?php include '../db.php';
$shop = $_GET['shop'];
$res = $conn->query("SELECT * FROM products WHERE shop_name='$shop' AND availability > 0");
while ($row = $res->fetch_assoc()) {
    echo "<div class='form-check mb-2'>";
    echo "<input class='form-check-input product-check' type='checkbox' name='products[]' value='{$row['id']}' data-price='{$row['price']}' onchange='calculateTotal()'>";
    echo "<label class='form-check-label'>{$row['product_name']} - ₹{$row['price']}</label>";
    echo "<input type='number' class='form-control mt-1 quantity-input' name='quantity[{$row['id']}]' value='1' min='1' max='{$row['availability']}' style='width:100px;' onchange='calculateTotal()'>";
    echo "</div>";
}
?>
