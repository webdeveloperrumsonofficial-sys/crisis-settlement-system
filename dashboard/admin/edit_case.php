<?php
require_once("../../includes/config.php");
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../../includes/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Invalid case ID.");
}

$case_id = $_GET['id'];
$sql = "SELECT * FROM cases WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $case_id);
$stmt->execute();
$result = $stmt->get_result();
$case = $result->fetch_assoc();
$stmt->close();

if (!$case) {
    die("Case not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Case</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
  <div class="container">
    <h3>Edit Case</h3>
    <form method="POST" action="update_case.php">
      <input type="hidden" name="id" value="<?= $case['id'] ?>">

      <div class="mb-3">
        <label class="form-label">Case Title</label>
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($case['title']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="5" required><?= htmlspecialchars($case['description']) ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
          <option <?= $case['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
          <option <?= $case['status'] === 'Judged' ? 'selected' : '' ?>>Judged</option>
          <option <?= $case['status'] === 'Resolved' ? 'selected' : '' ?>>Resolved</option>
          <option <?= $case['status'] === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary">Update Case</button>
      <a href="index.php#cases" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</body>
</html>