<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
$username = "root";
$password = "password";
$db='testdb';

// Create connection
$db =  new mysqli('localhost', $username, $password,$db) or  die("Connection failed: " . mysqli_connect_error());
echo "Connected successfully";
?>
</body>
</html>

