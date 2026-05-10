<?php

header("Location: profile.php?success=updated");
exit();
session_start();
require_once("../../includes/config.php");

// Ensure the user is authenticated
if (!isset($_POST['user_id']) || $_SESSION["user_id"] !== $_POST['user_id']) {
    header("Location: profile.php?error=unauthorized");
    exit();
}

$user_id = $_POST["user_id"];
$fullname = trim($_POST["fullname"]);
$email = trim($_POST["email"]);
$profile_picture = null;

// Upload directory
$upload_dir = "../../uploads/";

// Check if a new profile picture is uploaded
if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
    $file_tmp = $_FILES['profile_picture']['tmp_name'];
    $file_name = basename($_FILES['profile_picture']['name']);
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($file_ext, $allowed_exts)) {
        // Create a unique file name
        $new_file_name = 'profile_' . $user_id . '_' . time() . '.' . $file_ext;
        $target_file = $upload_dir . $new_file_name;

        // Move the uploaded file
        if (move_uploaded_file($file_tmp, $target_file)) {
            $profile_picture = $new_file_name;
        } else {
            header("Location: profile.php?error=upload_failed");
            exit();
        }
    } else {
        header("Location: profile.php?error=invalid_file");
        exit();
    }
}

// Prepare SQL query
if ($profile_picture) {
    $sql = "UPDATE users SET fullname = ?, email = ?, profile_picture = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $fullname, $email, $profile_picture, $user_id);
} else {
    $sql = "UPDATE users SET fullname = ?, email = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $fullname, $email, $user_id);
}

if ($stmt->execute()) {
    // Update session if fullname was changed
    $_SESSION["fullname"] = $fullname;
    header("Location: profile.php?success=updated");
} else {
    header("Location: profile.php?error=db");
}
exit();
?>
