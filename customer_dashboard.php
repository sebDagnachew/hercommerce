<?php
require 'db_connect.php'; // db_connect.php already starts the session

// Check if user is logged in and is a Customer
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'Customer') {
    header("Location: login.php");
    exit();
}

// Initialize cart session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add product to cart
if (isset($_GET['add'])) {
    $product_id = intval($_GET['add']);
    if (!in_array($product_id, $_SESSION['cart'])) {
        $_SESSION['cart'][] = $product_id;
        $cart_message = "Product added to cart!";
    } else {
        $cart_message = "Product already in cart!";
    }
}

// Remove product from cart
if (isset($_GET['remove'])) {
    $product_id = intval($_GET['remove']);
    if (($key = array_search($product_id, $_SESSION['cart'])) !== false) {
        unset($_SESSION['cart'][$key]);
        $cart_message = "Product removed from cart!";
    }
}

// Handle checkout
$checkout_message = '';
if (isset($_POST['checkout'])) {
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $product_id) {
            $customer_id = $_SESSION['id'];
            $stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res->num_rows > 0) {
                $product = $res->fetch_assoc();
                $quantity = 1;
                $total_price = $product['price'];
                $stmt2 = $conn->prepare("INSERT INTO orders (product_id, customer_id, quantity, total_price) VALUES (?, ?, ?, ?)");
                $stmt2->bind_param("iiid", $product_id, $customer_id, $quantity, $total_price);
                $stmt2->execute();
                $stmt2->close();
            }
            $stmt->close();
        }
        $_SESSION['cart'] = []; // clear cart
        $checkout_message = "Your order has been placed successfully!";
    } else {
        $checkout_message = "Your cart is empty!";
    }
}

// Fetch all products with seller info
$products = $conn->query("SELECT p.*, u.name AS seller_name, c.category_name 
                          FROM products p
                          LEFT JOIN users u ON p.seller_id = u.id
                          LEFT JOIN categories c ON p.category_id = c.id
                          ORDER BY p.created_at DESC");

// Fetch products in cart
$cart_items = [];
if (!empty($_SESSION['cart'])) {
    $ids = implode(',', $_SESSION['cart']);
    $cart_items_res = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    while ($row = $cart_items_res->fetch_assoc()) {
        $cart_items[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Dashboard | Edu Twins</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background: #f4f4f9; }
.card img { max-height: 180px; object-fit: cover; }
.btn-custom { background: #4a90e2; color: #fff; }
.btn-custom:hover { background: #357ABD; }
.cart-sidebar { position: fixed; top: 70px; right: 0; width: 300px; max-height: 80vh; overflow-y: auto; background: #fff; box-shadow: -3px 0 15px rgba(0,0,0,0.2); padding: 20px; display: none; z-index: 1050; }
.cart-header { display: flex; justify-content: space-between; align-items: center; }
.cart-btn { position: fixed; top: 80px; right: 20px; z-index: 1100; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary px-4">
    <a class="navbar-brand" href="#">Customer Dashboard</a>
    <div class="ms-auto">
        <span class="text-white me-3"><?= $_SESSION['user'] ?></span>
        <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</nav>

<button class="btn btn-warning cart-btn" onclick="toggleCart()">View Cart (<?= count($_SESSION['cart']) ?>)</button>

<div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header">
        <h5>Shopping Cart</h5>
        <button class="btn btn-sm btn-danger" onclick="toggleCart()">Close</button>
    </div>
    <hr>
    <?php if(!empty($cart_items)): ?>
        <ul class="list-group mb-3">
            <?php $total = 0; ?>
            <?php foreach($cart_items as $item): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <?= $item['product_name'] ?>
                    <span><?= $item['price'] ?> ETB 
                        <a href="customer_dashboard.php?remove=<?= $item['id'] ?>" class="btn btn-sm btn-danger ms-2">x</a>
                    </span>
                </li>
                <?php $total += $item['price']; ?>
            <?php endforeach; ?>
        </ul>
        <p><strong>Total: <?= $total ?> ETB</strong></p>
        <form method="POST">
            <button type="submit" name="checkout" class="btn btn-success w-100">Checkout / Pay</button>
        </form>
    <?php else: ?>
        <p class="text-muted">Your cart is empty.</p>
    <?php endif; ?>
</div>

<div class="container my-4">
    <?php if(isset($cart_message)): ?>
        <div class="alert alert-info"><?= $cart_message ?></div>
    <?php endif; ?>
    <?php if($checkout_message): ?>
        <div class="alert alert-success"><?= $checkout_message ?></div>
    <?php endif; ?>

    <h3 class="mb-3">Available Products</h3>
    <div class="row">
        <?php if($products->num_rows > 0): ?>
            <?php while($row = $products->fetch_assoc()): ?>
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm">
                        <img src="uploads/<?= $row['image'] ?>" class="card-img-top" alt="<?= $row['product_name'] ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= $row['product_name'] ?></h5>
                            <p class="card-text"><?= substr($row['description'],0,80) ?>...</p>
                            <p class="mb-1"><strong>Price:</strong> <?= $row['price'] ?> ETB</p>
                            <p class="mb-1"><strong>Category:</strong> <?= $row['category_name'] ?></p>
                            <p class="mb-1"><strong>Seller:</strong> <?= $row['seller_name'] ?></p>
                            <a href="customer_dashboard.php?add=<?= $row['id'] ?>" class="btn btn-custom w-100">Add to Cart</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-muted">No products available at the moment. Please check back later.</p>
        <?php endif; ?>
    </div>
</div>

<script>
function toggleCart() {
    const cart = document.getElementById('cartSidebar');
    cart.style.display = cart.style.display === 'block' ? 'none' : 'block';
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
