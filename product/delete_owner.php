<?php
include '../db.php';
session_start();

if (!isset($_SESSION['owner_email'])) {
    die("Unauthorized access");
}

$id = $_GET['id'];
$conn->query("DELETE FROM products WHERE id = $id");

header("Location: manage.php");
exit;
?>
