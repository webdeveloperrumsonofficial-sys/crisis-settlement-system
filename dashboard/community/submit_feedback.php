<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "community_member") {
    header("Location: ../../login.php");
    exit();
}
require_once("../../includes/config.php");

$user_id = $_SESSION["user_id"];
$feedback_msg = "";

$feedback_count = 0;
$fc_query = $conn->prepare("SELECT COUNT(*) AS total FROM feedback WHERE user_id = ?");
$fc_query->bind_param("i", $user_id);
$fc_query->execute();
$fc_result = $fc_query->get_result();
if ($fc_row = $fc_result->fetch_assoc()) {
    $feedback_count = $fc_row['total'];
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $feedback = trim($_POST["feedback"]);
    if (!empty($feedback)) {
       $stmt = $conn->prepare("INSERT INTO feedback (user_id, feedback_text) VALUES (?, ?)");
$stmt->bind_param("is", $user_id, $feedback);
        if ($stmt->execute()) {
            $feedback_msg = "<div class='alert alert-success'>Feedback submitted successfully!</div>";
        } else {
            $feedback_msg = "<div class='alert alert-danger'>Error submitting feedback.</div>";
        }
    } else {
        $feedback_msg = "<div class='alert alert-warning'>Feedback cannot be empty.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Submit Feedback</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h3 class="mb-4">Submit Feedback</h3>

    <?= $feedback_msg ?>

    <form method="POST" action="">
      <div class="mb-3">
        <label for="feedback" class="form-label">Your Feedback</label>
        <textarea class="form-control" id="feedback" name="feedback" rows="5" required></textarea>
      </div>
      <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i>Submit</button>
      <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
    </form>
  </div>
</body>
</html>
