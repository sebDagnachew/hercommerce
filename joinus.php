<?php
require 'db_connect.php'; // Include your database connection

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = $_POST['role']; // Seller or Customer
    $message = trim($_POST['message']);

    // Basic validation
    if (empty($name) || empty($email) || empty($role)) {
        $error = "Please fill all required fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO join_requests (name, email, role, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $role, $message);
        if ($stmt->execute()) {
            $success = "Thank you, $name! Your request has been submitted. We'll contact you soon.";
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
<title>Join Us | ArtisHub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background: #f8f9fa; }
.card { max-width: 600px; margin: 60px auto; padding: 30px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
.btn-custom { background: #4a90e2; color: #fff; }
.btn-custom:hover { background: #357ABD; }
</style>
</head>
<body>

<div class="card">
    <h3 class="text-center mb-4">Join ArtisHub</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">I want to join as</label>
            <select name="role" class="form-select" required>
                <option value="">-- Select Role --</option>
                <option value="Seller">Seller</option>
                <option value="Customer">Customer</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Message (Optional)</label>
            <textarea name="message" class="form-control" rows="4"></textarea>
        </div>

        <button type="submit" class="btn btn-custom w-100">Submit</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
