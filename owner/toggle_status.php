<?php
include '../db.php';
session_start();

if (!isset($_SESSION['owner_email'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$current_status = $_GET['status'];

// Toggle between 1 and 0
$new_status = ($current_status == 1) ? 0 : 1;

$conn->query("UPDATE product SET is_active = $new_status WHERE id = $id");

header("Location: view_products.php");
exit();
?>
