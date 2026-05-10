<?php
// update_case_status.php
require_once("../../includes/config.php");
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "leader") {
    header("Location: ../../includes/config.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $case_id = intval($_POST["case_id"]);
    $new_status = $_POST["status"];

    // Validate allowed statuses
    $allowed = ["Judged", "Rejected"];
    if (!in_array($new_status, $allowed)) {
        $_SESSION["error"] = "Invalid case status.";
        header("Location: index.php#cases");
        exit();
    }

    $stmt = $conn->prepare("UPDATE cases SET status = ? WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("si", $new_status, $case_id);
        if ($stmt->execute()) {
            $_SESSION["success"] = "Case marked as '{$new_status}' successfully.";
        } else {
            $_SESSION["error"] = "Failed to update case status.";
        }
        $stmt->close();
    } else {
        $_SESSION["error"] = "Query error: " . $conn->error;
    }
}

header("Location: index.php#cases");
exit();