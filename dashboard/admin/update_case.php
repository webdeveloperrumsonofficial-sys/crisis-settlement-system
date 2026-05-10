<?php
require_once("../../includes/config.php");
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../../includes/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST["id"];
    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $status = trim($_POST["status"]);

    $sql = "UPDATE cases SET title = ?, description = ?, status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $title, $description, $status, $id);

    if ($stmt->execute()) {
        $_SESSION['update_success'] = "Case updated successfully.";
    } else {
        $_SESSION['update_error'] = "Update failed.";
    }

    $stmt->close();
    header("Location: index.php#cases");
    exit();
}
?>