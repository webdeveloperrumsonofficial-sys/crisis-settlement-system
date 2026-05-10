<?php
require_once("../../includes/config.php");
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../../includes/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $case_id = $_POST["case_id"];
    $admin_note = trim($_POST["admin_note"]);
    $parastatal = trim($_POST["parastatal"]);

    $sql = "UPDATE cases 
            SET admin_note = ?, parastatal = ?, status = 'Forwarded'
            WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $admin_note, $parastatal, $case_id);
    
    if ($stmt->execute()) {
        $_SESSION['report_success'] = "Case forwarded to <strong>$parastatal</strong> successfully.";
    } else {
        $_SESSION['report_error'] = "Failed to forward the case.";
    }

    $stmt->close();
    header("Location: index.php#cases");
    exit();
}
?>