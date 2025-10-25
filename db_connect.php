<?php
session_start(); // Start session

$servername = "localhost";
$username = "root";
$password = "";
$database = "ArtisHub";
$port = 3307; // Add this line for your custom MySQL port

// Create connection
$conn = new mysqli($servername, $username, $password, $database, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

