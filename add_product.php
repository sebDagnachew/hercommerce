<?php
require 'db_connect.php';

// Check if user is logged in and is a seller
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'Seller') {
    header("Location: login.php");
    exit();
}

$seller_id = $_SESSION['id'];
$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = trim($_POST['product_name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $img_name = time() . '_' . $_FILES['image']['name'];
        $img_tmp = $_FILES['image']['tmp_name'];
        $img_path = 'uploads/' . $img_name;

        if (!move_uploaded_file($img_tmp, $img_path)) {
            $error = "Failed to upload image.";
        }
    } else {
        $error = "Please select a product image.";
    }

    if (!$error) {
        $stmt = $conn->prepare("INSERT INTO products (seller_id, category_id, product_name, description, price, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissds", $seller_id, $category_id, $product_name, $description, $price, $img_name);

        if ($stmt->execute()) {
            $success = "Product added successfully!";
        } else {
            $error = "Failed to add product.";
        }
        $stmt->close();
    }
}

// Fetch categories for dropdown
$categories = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Product | Seller Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
      body { font-family: 'Poppins', sans-serif; background: #f4f4f9; }
      .btn-custom { background: #4a90e2; color: #fff; }
      .btn-custom:hover { background: #357ABD; }
      .card { max-width: 600px; margin: 40px auto; padding: 20px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
  </style>
</head>
<body>

<div class="card">
    <h3 class="mb-4 text-center">Add New Product</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="product_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Price (ETB)</label>
            <input type="number" name="price" class="form-control" step="0.01" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Select Category --</option>
                <?php while($cat = $categories->fetch_assoc()): ?>
                    <option value="<?= $cat['id'] ?>"><?= $cat['category_name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Product Image</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>

        <button type="submit" class="btn btn-custom w-100">Add Product</button>
        <a href="seller_dashboard.php" class="btn btn-secondary w-100 mt-2">Back to Dashboard</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
