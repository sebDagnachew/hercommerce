<?php
// Define your list of advisors
$advisors = [
    ["name" => "Dr. Mekdes Alemu", "specialty" => "Intellectual Property", "contact" => "mekdes@lawfirm.com"],
    ["name" => "Ato Dawit Bekele", "specialty" => "Corporate Law", "contact" => "dawit@lawfirm.com"],
    ["name" => "W/ro Selam Fikre", "specialty" => "Family Law", "contact" => "selam@lawfirm.com"],
    ["name" => "Dr. Yohannes Getachew", "specialty" => "Civil & Contract Law", "contact" => "yohannes@lawfirm.com"],
];

// Initialize message and advisor
$message = "";
$selectedAdvisor = null;

// When the button is clicked
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Simulate waiting (like searching)
    sleep(2);

    // Pick a random advisor
    $selectedAdvisor = $advisors[array_rand($advisors)];
    $message = "You are now connected to a legal advisor!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Connect to Legal Advisor</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 40px;
      background-color: #fafafa;
    }
    .container {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      max-width: 500px;
      margin: auto;
    }
    button {
      background-color: #0066cc;
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover {
      background-color: #004c99;
    }
    .advisor {
      background-color: #f1f1f1;
      border-radius: 8px;
      padding: 15px;
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Connect to a Legal Advisor</h2>
    <form method="POST" action="">
      <button type="submit" name="connectBtn">Connect</button>
    </form>

    <?php if (!empty($message)): ?>
      <p style="color:green; font-weight:bold;"><?php echo $message; ?></p>

      <div class="advisor">
        <h3><?php echo $selectedAdvisor["name"]; ?></h3>
        <p><strong>Specialty:</strong> <?php echo $selectedAdvisor["specialty"]; ?></p>
        <p><strong>Contact:</strong> <?php echo $selectedAdvisor["contact"]; ?></p>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
