<?php
require_once("../../includes/config.php");
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "leader") {
    header("Location: ../../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = $_SESSION["user_id"];
    $fullname = trim($_POST["fullname"]);
    $contact = trim($_POST["contact"]);

    // Validate input
    if (empty($fullname) || empty($contact)) {
        $_SESSION["error"] = "Both name and contact are required.";
        header("Location: index.php#profile");
        exit();
    }

    // Prepare update
    $stmt = $conn->prepare("UPDATE users SET fullname = ?, contact = ? WHERE id = ?");
    if (!$stmt) {
        $_SESSION["error"] = "Failed to prepare update: " . $conn->error;
        header("Location: index.php#profile");
        exit();
    }

    $stmt->bind_param("ssi", $fullname, $contact, $user_id);
    if ($stmt->execute()) {
        $_SESSION["success"] = "Profile updated successfully.";

        // Also update session fullname if you're displaying it
        $_SESSION["fullname"] = $fullname;
    } else {
        $_SESSION["error"] = "Update failed: " . $stmt->error;
    }
    $stmt->close();
}

header("Location: index.php#profile");
exit();
