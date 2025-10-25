<?php
require 'db_connect.php';

// Check if user is logged in and is a seller
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'Seller') {
    header("Location: login.php");
    exit();
}

$seller_id = $_SESSION['id'];

// Check if product ID is passed
if (!isset($_GET['id'])) {
    header("Location: seller_dashboard.php");
    exit();
}

$product_id = intval($_GET['id']);

// Fetch product to delete image
$stmt = $conn->prepare("SELECT image FROM products WHERE id = ? AND seller_id = ?");
$stmt->bind_param("ii", $product_id, $seller_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    header("Location: seller_dashboard.php");
    exit();
}

$product = $result->fetch_assoc();
$stmt->close();

// Delete image from server
if (file_exists('uploads/' . $product['image'])) {
    unlink('uploads/' . $product['image']);
}

// Delete product from database
$stmt = $conn->prepare("DELETE FROM products WHERE id = ? AND seller_id = ?");
$stmt->bind_param("ii", $product_id, $seller_id);
$stmt->execute();
$stmt->close();

header("Location: seller_dashboard.php?deleted=1");
exit();
?>
