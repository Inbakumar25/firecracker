<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $qty = $_POST['quantity'];

    // Initialize cart if not exists
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    // Add to cart (simple array logic)
    $_SESSION['cart'][] = [
    'id' => $product_id,
    'product_name' => $name,  // ✅ use 'product_name'
    'price' => $price,
    'quantity' => $qty
];


    header("Location: ../display/display_products.php?shop=" . urlencode($_GET['shop']));
    exit;
}
?>
