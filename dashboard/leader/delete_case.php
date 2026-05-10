<?php
require_once("../../includes/config.php");
session_start();

// Only allow leaders
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "leader") {
    header("Location: ../../includes/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["case_id"])) {
    $case_id = intval($_POST["case_id"]);

    $stmt = $conn->prepare("DELETE FROM cases WHERE id = ?");
    $stmt->bind_param("i", $case_id);

    if ($stmt->execute()) {
        $_SESSION["message"] = "Case deleted successfully.";
    } else {
        $_SESSION["error"] = "Failed to delete the case.";
    }

    $stmt->close();
}

header("Location: index.php#cases");
exit();
