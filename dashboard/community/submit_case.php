<?php
session_start();
require_once("../../includes/config.php");

// Ensure the user is logged in and is a community member
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "community_member") {
    header("Location: ../../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $location = trim($_POST["location"]);
    $user_id = $_SESSION["user_id"];
    $status = "Pending"; // default status

    if (empty($title) || empty($description) || empty($location)) {
        $_SESSION["case_error"] = "All fields are required.";
        header("Location: index.php#report-case");
        exit();
    }

    // Insert into the cases table
    $stmt = $conn->prepare("INSERT INTO cases (user_id, title, description, location, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    if ($stmt) {
        $stmt->bind_param("issss", $user_id, $title, $description, $location, $status);
        if ($stmt->execute()) {
            $_SESSION["case_success"] = "Case submitted successfully.";
        } else {
            $_SESSION["case_error"] = "Failed to submit case. Please try again.";
        }
        $stmt->close();
    } else {
        $_SESSION["case_error"] = "Database error. Please contact admin.";
    }

    header("Location: index.php#report-case");
    exit();
}
?>
