<?php
session_start();
require_once "config.php"; // Make sure this points to your DB connection file

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize input
    $fullname = trim($_POST["fullname"]);
    $email    = trim($_POST["email"]);
    $phone    = trim($_POST["phone"]);
    $role     = trim($_POST["role"]);
    $password = password_hash(trim($_POST["password"]), PASSWORD_DEFAULT);

    // Prepare SQL to insert user
    $sql = "INSERT INTO users (fullname, email, phone, role, password) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sssss", $fullname, $email, $phone, $role, $password);
        
        if ($stmt->execute()) {
            // Registration success
            header("Location: ../login.php?registered=1");
            exit();
        } else {
            // Error inserting
            $_SESSION["error"] = "Registration failed. Try again.";
            header("Location: ../register.php");
            exit();
        }
    } else {
        // SQL prepare error
        $_SESSION["error"] = "Server error. Please try again later.";
        header("Location: ../register.php");
        exit();
    }
} else {
    // Direct access not allowed
    header("Location: ../register.php");
    exit();
}



?>
