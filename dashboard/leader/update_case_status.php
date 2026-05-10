<?php
require_once("../../includes/config.php");
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "leader") {
    header("Location: ../../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $case_id = intval($_POST["case_id"]);
    $new_status = $_POST["status"];

    $stmt = $conn->prepare("UPDATE cases SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $case_id);
    if ($stmt->execute()) {
        $_SESSION["success"] = "Case updated.";
    } else {
        $_SESSION["error"] = "Failed to update case.";
    }
    $stmt->close();
}

header("Location: index.php#cases");
exit();
?>
