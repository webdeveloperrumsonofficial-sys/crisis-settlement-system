<?php
// Database credentials
$host     = "localhost";
$username = "root";        // Default XAMPP username
$password = "";            // Default XAMPP password (usually empty)
$database = "rural_crisis"; // Change this to your actual DB name

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
