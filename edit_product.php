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

// Get product ID from URL
if (!isset($_GET['id'])) {
    header("Location: seller_dashboard.php");
    exit();
}

$product_id = intval($_GET['id']);

// Fetch product
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ? AND seller_id = ?");
$stmt->bind_param("ii", $product_id, $seller_id);
$stmt->execute();
$product_result = $stmt->get_result();

if ($product_result->num_rows == 0) {
    header("Location: seller_dashboard.php");
    exit();
}

$product = $product_result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = trim($_POST['product_name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];

    // Check if image is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $img_name = time() . '_' . $_FILES['image']['name'];
        $img_tmp = $_FILES['image']['tmp_name'];
        $img_path = 'uploads/' . $img_name;

        if (!move_uploaded_file($img_tmp, $img_path)) {
            $error = "Failed to upload image.";
        } else {
            // Delete old image
            if (file_exists('uploads/' . $product['image'])) {
                unlink('uploads/' . $product['image']);
            }
        }
    } else {
        $img_name = $product['image']; // keep old image
    }

    if (!$error) {
        $stmt = $conn->prepare("UPDATE products SET product_name=?, description=?, price=?, category_id=?, image=? WHERE id=? AND seller_id=?");
        $stmt->bind_param("ssdiiii", $product_name, $description, $price, $category_id, $img_name, $product_id, $seller_id);

        if ($stmt->execute()) {
            $success = "Product updated successfully!";
            $product['product_name'] = $product_name;
            $product['description'] = $description;
            $product['price'] = $price;
            $product['category_id'] = $category_id;
            $product['image'] = $img_name;
        } else {
            $error = "Failed to update product.";
        }
        $stmt->close();
    }
}

// Fetch categories
$categories = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Product | Seller Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { font-family: 'Poppins', sans-serif; background: #f4f4f9; }
    .btn-custom { background: #4a90e2; color: #fff; }
    .btn-custom:hover { background: #357ABD; }
    .card { max-width: 600px; margin: 40px auto; padding: 20px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
    .img-preview { max-height: 150px; object-fit: cover; margin-bottom: 10px; }
</style>
</head>
<body>

<div class="card">
    <h3 class="mb-4 text-center">Edit Product</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="product_name" class="form-control" value="<?= htmlspecialchars($product['product_name']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($product['description']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Price (ETB)</label>
            <input type="number" name="price" class="form-control" step="0.01" value="<?= $product['price'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Select Category --</option>
                <?php while($cat = $categories->fetch_assoc()): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($cat['id']==$product['category_id'])?'selected':'' ?>><?= $cat['category_name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <img src="uploads/<?= $product['image'] ?>" alt="Current Image" class="img-preview">
        </div>

        <div class="mb-3">
            <label class="form-label">Change Image (optional)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-custom w-100">Update Product</button>
        <a href="seller_dashboard.php" class="btn btn-secondary w-100 mt-2">Back to Dashboard</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
