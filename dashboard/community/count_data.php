<?php
// count_data.php
session_start();
require_once("../../includes/config.php");

$user_id = $_SESSION['user_id'] ?? 0;

$response = [
    "cases" => 0,
    "feedback" => 0
];

// Count submitted cases
$stmt1 = $conn->prepare("SELECT COUNT(*) FROM cases WHERE user_id = ?");
$stmt1->bind_param("i", $user_id);
$stmt1->execute();
$stmt1->bind_result($response["cases"]);
$stmt1->fetch();
$stmt1->close();

// Count feedbacks
$stmt2 = $conn->prepare("SELECT COUNT(*) FROM feedback WHERE user_id = ?");
$stmt2->bind_param("i", $user_id);
$stmt2->execute();
$stmt2->bind_result($response["feedback"]);
$stmt2->fetch();
$stmt2->close();

header('Content-Type: application/json');
echo json_encode($response);
