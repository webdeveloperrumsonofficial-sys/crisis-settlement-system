<?php
require_once("../../includes/config.php");
session_start();

// Only allow leaders
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'leader') {
    header("Location: ../../includes/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['case_id'])) {
    $case_id = intval($_POST['case_id']);
    
    $sql = "UPDATE cases SET status = 'Judged' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $case_id);
    
    if ($stmt->execute()) {
        // Optional: flash message
    }
    $stmt->close();
}

header("Location: index.php"); // or the correct leader dashboard page
exit();
?>