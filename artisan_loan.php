<?php
// List of banks
$banks = [
    ["name" => "Commercial Bank of Ethiopia", "loan_type" => "Small Business Loan", "contact" => "cbe@bank.com"],
    ["name" => "Awash Bank", "loan_type" => "Artisan Loan", "contact" => "awash@bank.com"],
    ["name" => "Dashen Bank", "loan_type" => "Startup Loan", "contact" => "dashen@bank.com"],
    ["name" => "Nib International Bank", "loan_type" => "Microfinance Loan", "contact" => "nib@bank.com"],
];

$message = "";
$selectedBank = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $artisanName = htmlspecialchars($_POST['name']);
    $artisanID = htmlspecialchars($_POST['id_number']);
    $artisanBusiness = htmlspecialchars($_POST['business']);
    $loanAmount = htmlspecialchars($_POST['amount']);
    $loanPurpose = htmlspecialchars($_POST['purpose']);
    $guarantor = htmlspecialchars($_POST['guarantor']);
   // Check if bank is selected
    $bankIndex = isset($_POST['bank']) ? intval($_POST['bank']) : null;

    // Handle file uploads
    $uploadDir = "uploads/";
    $idFile = $uploadDir . basename($_FILES["id_file"]["name"]);
    $licenseFile = $uploadDir . basename($_FILES["license_file"]["name"]);
    $statementFile = $uploadDir . basename($_FILES["statement_file"]["name"]);

    move_uploaded_file($_FILES["id_file"]["tmp_name"], $idFile);
    move_uploaded_file($_FILES["license_file"]["tmp_name"], $licenseFile);
    move_uploaded_file($_FILES["statement_file"]["tmp_name"], $statementFile);

    // Assign selected bank
    if (isset($banks[$bankIndex])) {
        $selectedBank = $banks[$bankIndex];
        $message = "Hello $artisanName! Your loan request has been submitted successfully to " . $selectedBank['name'];
    } else {
        $message = "Invalid bank selection.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Artisan Loan Request - Ethiopia</title>
<style>
body { font-family: Arial, sans-serif; margin: 40px; background-color: #fafafa; }
.container { background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 3px 8px rgba(0,0,0,0.1); max-width: 600px; margin: auto; }
input, textarea, select, button { width: 100%; padding: 10px; margin: 8px 0; border-radius: 5px; border: 1px solid #ccc; }
button { background-color: #28a745; color: white; border: none; cursor: pointer; }
button:hover { background-color: #218838; }
.bank { background-color: #f1f1f1; border-radius: 8px; padding: 15px; margin-top: 20px; }
.success { color: green; font-weight: bold; }
</style>
</head>
<body>
<div class="container">
<h2>Artisan Loan Request Form</h2>
<form method="POST" action="" enctype="multipart/form-data">
    <label for="name">Full Name</label>
    <input type="text" id="name" name="name" placeholder="Enter your name" required>

    <label for="id_number">National ID</label>
    <input type="text" id="id_number" name="id_number" placeholder="Enter your ID number" required>

    <label for="business">Business / Trade Type</label>
    <input type="text" id="business" name="business" placeholder="Enter your business type" required>

    <label for="amount">Loan Amount Needed (ETB)</label>
    <input type="number" id="amount" name="amount" placeholder="Enter loan amount" required>

    <label for="purpose">Loan Purpose</label>
    <textarea id="purpose" name="purpose" placeholder="Describe how the loan will be used" required></textarea>

    <label for="guarantor">Guarantor Name (if any)</label>
    <input type="text" id="guarantor" name="guarantor" placeholder="Enter guarantor name">

    <label for="bank">Select Bank</label>
    <select id="bank" name="bank" required>
        <option value="">-- Select a Bank --</option>
        <?php foreach ($banks as $index => $bank): ?>
            <option value="<?php echo $index; ?>">
                <?php echo $bank['name'] . " (" . $bank['loan_type'] . ")"; ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="id_file">Upload ID</label>
    <input type="file" id="id_file" name="id_file" required>

    <label for="license_file">Upload Business License (if available)</label>
    <input type="file" id="license_file" name="license_file">

    <label for="statement_file">Upload Bank Statements</label>
    <input type="file" id="statement_file" name="statement_file">

    <button type="submit">Submit Loan Request</button>
</form>

<?php if (!empty($message) && $selectedBank): ?>
    <p class="success"><?php echo $message; ?></p>
    <div class="bank">
        <h3>Selected Bank: <?php echo $selectedBank["name"]; ?></h3>
        <p><strong>Loan Type:</strong> <?php echo $selectedBank["loan_type"]; ?></p>
        <p><strong>Contact:</strong> <?php echo $selectedBank["contact"]; ?></p>
        <p><strong>Loan Amount:</strong> <?php echo $loanAmount; ?> ETB</p>
        <p><strong>Loan Purpose:</strong> <?php echo $loanPurpose; ?></p>
        <p><strong>Guarantor:</strong> <?php echo $guarantor ?: "None"; ?></p>
    </div>
<?php endif; ?>
</div>
</body>
</html>
