<?php
require 'db_connect.php'; // Database connection

$error = '';
$success = '';

// Handle patent submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $product = trim($_POST['product']);

    // Validate
    if (empty($name) || empty($email) || empty($product)) {
        $error = "Please fill all required fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO patent_requests (name, email, product_description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $product);
        if ($stmt->execute()) {
            $success = "Thank you, $name! Your patent request has been submitted. We will contact you soon.";
        } else {
            $error = "Failed to submit your request. Please try again.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patent & Design Protection | ArtisHub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background: #f8f9fa; }
.card { max-width: 700px; margin: 60px auto; padding: 30px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
.btn-custom { background: #4a90e2; color: #fff; }
.btn-custom:hover { background: #357ABD; }
.resource-card { border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); padding: 20px; transition: transform 0.3s; }
.resource-card:hover { transform: translateY(-5px); }
</style>
</head>
<body>

<div class="container">
    <h2 class="text-center mt-4 mb-4">Patent & Design Protection</h2>
    
    <div class="card">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Your Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Product Description</label>
                <textarea name="product" class="form-control" rows="4" required></textarea>
            </div>

            <button type="submit" class="btn btn-custom w-100">Submit Patent Request</button>
        </form>
    </div>

    <div class="mt-5">
        <h3 class="mb-3">Educational Resources</h3>
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="resource-card text-center p-3">
                    <i class="fas fa-file-pdf fa-2x mb-2" style="color:#4a90e2;"></i>
                    <h5>How to register a patent (English)</h5>
                    <a href="assets/patent.pdf" download class="btn btn-outline-primary btn-sm mt-2">Download PDF</a>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="resource-card text-center p-3">
                    <i class="fas fa-file-pdf fa-2x mb-2" style="color:#4a90e2;"></i>
                    <h5>መንገድ ወደ ፓተንት ምዝገባ (Amharic)</h5>
                    <a href="#" download class="btn btn-outline-primary btn-sm mt-2">Download PDF</a>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5 mb-5">
        <a href="seller_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
