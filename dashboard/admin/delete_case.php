<?php
require_once("../../includes/config.php");
session_start();

// Admin session check
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../../includes/login.php");
    exit();
}

if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
    $id = intval($_GET["id"]);

    // Prepare delete statement
    $sql = "DELETE FROM cases WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['delete_success'] = "Case deleted successfully.";
    } else {
        $_SESSION['delete_error'] = "Delete failed: " . $stmt->error;
    }

    $stmt->close();
} else {
    $_SESSION['delete_error'] = "Invalid case ID.";
}

// ✅ Always redirect back to dashboard
header("Location: index.php#cases");
exit();
?>