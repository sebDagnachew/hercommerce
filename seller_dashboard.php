<?php
require 'db_connect.php';

// Check if user is logged in and is a seller
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'Seller') {
    header("Location: login.php");
    exit();
}

// Fetch seller info
$seller_email = $_SESSION['user'];
$seller_id = $_SESSION['id'];

// Handle product deletion
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM products WHERE id = $delete_id AND seller_id = $seller_id");
    header("Location: seller_dashboard.php");
}

// Fetch products
$products = $conn->query("SELECT p.*, c.category_name FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.id
                          WHERE p.seller_id = $seller_id ORDER BY p.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard | Edu Twins</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f4f9; }
        .navbar { background: #4a90e2; }
        .navbar .navbar-brand, .navbar .nav-link { color: #fff; }
        .card img { max-height: 150px; object-fit: cover; }
        .btn-custom { background: #4a90e2; color: #fff; }
        .btn-custom:hover { background: #357ABD; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand" href="#">Seller Dashboard</a>
    <div class="ms-auto">
        <span class="text-white me-3"><?= $_SESSION['user'] ?></span>
        <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Your Products</h3>
        <a href="add_product.php" class="btn btn-custom">Add New Product</a>
    </div>

    <div class="row">
        <?php if ($products->num_rows > 0): ?>
            <?php while($row = $products->fetch_assoc()): ?>
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm">
                        <img src="uploads/<?= $row['image'] ?>" class="card-img-top" alt="<?= $row['product_name'] ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= $row['product_name'] ?></h5>
                            <p class="card-text"><?= substr($row['description'],0,80) ?>...</p>
                            <p class="mb-1"><strong>Price:</strong> <?= $row['price'] ?> ETB</p>
                            <p class="mb-1"><strong>Category:</strong> <?= $row['category_name'] ?></p>
                            <a href="edit_product.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="seller_dashboard.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-muted">You have no products yet. Click "Add New Product" to start selling!</p>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
