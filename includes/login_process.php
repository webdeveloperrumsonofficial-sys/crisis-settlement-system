<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "config.php"; // Adjusted to match folder level

// Ensure request is POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["fullname"] = $user["fullname"];
            $_SESSION["role"] = $user["role"];

            // Redirect based on role
            switch ($user["role"]) {
                case "community_member":
                    header("Location: ../dashboard/community/index.php");
                    break;
                case "youth":
                    header("Location: ../dashboard/youth/index.php");
                    break;
                case "leader":
                    header("Location: ../dashboard/leader/index.php");
                    break;
                case "ngo":
                    header("Location: ../dashboard/ngo/index.php");
                    break;
                case "admin":
                    header("Location: ../dashboard/admin/index.php");
                    break;
                default:
                    header("Location: ../dashboard/index.php");
            }
            exit();
        } else {
            $_SESSION["error"] = "Invalid password.";
            header("Location: ../login.php");
            exit();
        }
    } else {
        $_SESSION["error"] = "User not found.";
        header("Location: ../login.php");
        exit();
    }
} else {
    // Direct access prevention
    header("Location: ../login.php");
    exit();
}
