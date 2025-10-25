<?php
require 'db_connect.php';

// Fetch all products with seller info
$sql = "SELECT p.id, p.product_name, p.description, p.price, p.image, u.name AS seller_name 
        FROM products p 
        JOIN users u ON p.seller_id = u.id 
        ORDER BY p.id DESC";
$result = $conn->query($sql);

// Fetch total sellers and products for revenue explanation
$total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$total_sellers = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='Seller'")->fetch_assoc()['total'];
$platform_fee_percent = 5; // Platform takes 5% per product sold
$estimated_revenue = ($platform_fee_percent/100) * $total_products * 1000; // assuming avg 1000 ETB per product
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Marketplace | ArtisHub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background: #f8f9fa; }
.header { background: #4a90e2; color: #fff; padding: 20px 0; text-align: center; }
.header h1 { margin: 0; }
.card { border: none; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s; }
.card:hover { transform: translateY(-5px); box-shadow: 0 12px 24px rgba(0,0,0,0.2); }
.product-img { height: 200px; object-fit: cover; border-radius: 12px 12px 0 0; }
.footer { background: rgba(0,0,0,0.55); color: #fff; text-align: center; padding: 20px 0; margin-top: 40px; }
</style>
</head>
<body>

<!-- Header -->
<div class="header">
    <h1>ArtisHub Marketplace</h1>
    <p>Discover authentic Ethiopian handcrafted products</p>
</div>

<!-- Revenue / How it works -->
<section class="container my-5">
    <div class="row text-center mb-4">
        <div class="col-md-4">
            <div class="p-4 bg-white rounded shadow">
                <i class="fas fa-users fa-3x mb-2 text-primary"></i>
                <h4>Total Sellers</h4>
                <p><?= $total_sellers ?> active artisans</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-white rounded shadow">
                <i class="fas fa-box-open fa-3x mb-2 text-primary"></i>
                <h4>Total Products</h4>
                <p><?= $total_products ?> unique items</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-white rounded shadow">
                <i class="fas fa-hand-holding-dollar fa-3x mb-2 text-primary"></i>
                <h4>Platform Revenue</h4>
                <p>Estimated: <?= number_format($estimated_revenue) ?> ETB (<?= $platform_fee_percent ?>% per sale)</p>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="container my-5">
    <h2 class="mb-4 text-center">Available Products</h2>
    <div class="row g-4">
        <?php if($result->num_rows > 0): ?>
            <?php while($product = $result->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="card h-100">
                        <img src="uploads/<?= htmlspecialchars($product['image']) ?>" class="product-img" alt="<?= htmlspecialchars($product['product_name']) ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($product['product_name']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars(substr($product['description'],0,100)) ?>...</p>
                            <p><strong>Price:</strong> <?= number_format($product['price'],2) ?> ETB</p>
                            <p><strong>Seller:</strong> <?= htmlspecialchars($product['seller_name']) ?></p>
                            <a href="#" class="btn btn-primary w-100">Buy Now</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center">No products available at the moment. Check back later!</p>
        <?php endif; ?>
    </div>
</section>

<!-- Footer -->
<div class="footer">
    <p>© 2025 ArtisHub. Empowering Ethiopian Artisans. All rights reserved.</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
