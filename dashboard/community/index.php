<?php
session_start();
require_once("../../includes/config.php");
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "community_member") {
    header("Location: ../../login.php");
    exit();
}
$fullname = $_SESSION["fullname"];
$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("SELECT title, description, location, status, created_at FROM cases WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Community Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f1f5f9; }
    .sidebar { min-height: 100vh; background-color: #134e4a; color: #fff; }
    .sidebar a { color: #d1fae5; text-decoration: none; }
    .sidebar a:hover { color: #ffffff; background: #0f766e; padding-left: 10px; border-left: 4px solid #ffffff; }
    .navbar { background-color: #0f766e; }
    .content { padding: 2rem; }
    .form-section { margin-top: 40px; }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
    <nav class="col-md-3 col-lg-2 d-md-block sidebar py-4 px-3">
      <h4 class="mb-4">Community Panel</h4>
      <ul class="nav flex-column">
        <li class="nav-item mb-2"><a class="nav-link" href="#" onclick="showSection('dashboard-section')"><i class="bi bi-house-door me-2"></i> Dashboard</a></li>
        <li class="nav-item mb-2"><a class="nav-link" href="profile.php"><i class="bi bi-person-lines-fill me-2"></i> My Profile</a></li>
        <li class="nav-item mb-2"><a class="nav-link" href="submit_feedback.php"><i class="bi bi-chat-dots me-2"></i> Submit Feedback</a></li>
        <li class="nav-item mb-2"><a class="nav-link" href="#report-case"><i class="bi bi-flag-fill me-2"></i> Report a Case</a></li>
        <li class="nav-item mb-2"><a class="nav-link" href="#"><i class="bi bi-bell me-2"></i> Notifications</a></li>
        <li class="nav-item mt-4"><a class="nav-link text-danger" href="../../includes/logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
      </ul>
    </nav>

    <main class="col-md-9 ms-sm-auto col-lg-10 content">
      <div class="d-flex justify-content-between flex-wrap align-items-center pb-3 mb-4 border-bottom">
        <h2>Welcome, <?= htmlspecialchars($fullname) ?> 👋</h2>
        <div>
          <a href="#report-case" class="btn btn-danger me-2"><i class="bi bi-flag-fill me-1"></i> Report a Case</a>
          <a href="submit_feedback.php" class="btn btn-success"><i class="bi bi-plus-circle me-1"></i> Submit Feedback</a>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <div class="card text-white bg-primary shadow">
            <div class="card-body">Submitted Cases<h3 id="caseCount">0</h3></div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card text-white bg-success shadow">
            <div class="card-body">Feedback Given<h3 id="feedbackCount">0</h3></div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card text-white bg-info shadow-sm">
            <div class="card-body"><h5 class="card-title"><i class="bi bi-geo-alt me-2"></i> Settlements Involved</h5><h3>5</h3></div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card text-white bg-warning shadow-sm">
            <div class="card-body"><h5 class="card-title"><i class="bi bi-bell me-2"></i> Notifications</h5><h3>3</h3></div>
          </div>
        </div>
      </div>

      <div class="card border-0 shadow-sm mb-5">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title m-0"><i class="bi bi-flag-fill me-2"></i>Cases Reported</h5>
          </div>
          <div class="table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Title</th>
                  <th>Date</th>
                  <th>Description</th>
                   <th>location</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if ($result->num_rows > 0) {
                  $i = 1;
                  while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>{$i}</td>";
                    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                    echo "<td>" . date("F j, Y", strtotime($row['created_at'])) . "</td>";
                    echo "<td>" . htmlspecialchars($row['description']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['location']) . "</td>";
                    echo "<td><span class='badge bg-" .
                         ($row['status'] === 'Resolved'  ? 'success' :
                          ($row['status'] === 'Pending' ? 'warning text-dark' : 'danger')) .
                         "'>" . htmlspecialchars($row['status']) . "</span></td>";
                    echo "</tr>";
                    $i++;
                  }
                } else {
                  echo "<tr><td colspan='5' class='text-center text-muted'>No cases submitted yet.</td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="card shadow-sm form-section" id="report-case">
        <div class="card-header bg-danger text-white">
          <h5><i class="bi bi-flag-fill me-2"></i> Report a Critical Case</h5>
        </div>
        <div class="card-body">
          <?php if (isset($_SESSION["case_success"])): ?>
            <div class="alert alert-success"><?= $_SESSION["case_success"]; unset($_SESSION["case_success"]); ?></div>
          <?php endif; ?>
          <?php if (isset($_SESSION["case_error"])): ?>
            <div class="alert alert-danger"><?= $_SESSION["case_error"]; unset($_SESSION["case_error"]); ?></div>
          <?php endif; ?>
          <form action="submit_case.php" method="POST">
            <div class="mb-2">
              <label for="title" class="form-label">Case Title</label>
              <input type="text" name="title" id="title" class="form-control" required>
            </div>
            <div class="mb-2">
              <label for="description" class="form-label">Case Description</label>
              <textarea name="description" id="description" rows="4" class="form-control" required></textarea>
            </div>
            <div class="mb-2">
              <label for="location" class="form-label">Location</label>
              <input type="text" name="location" id="location" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-danger">Submit Case</button>
          </form>
        </div>
      </div>

    </main>
  </div>
</div>

<script>
function showSection(sectionId) {
  document.querySelectorAll('#dashboard-section, #profile-section').forEach(function(section) {
    section.style.display = 'none';
  });
  document.getElementById(sectionId).style.display = 'block';
}

document.addEventListener("DOMContentLoaded", function () {
  fetch("count_data.php")
    .then(response => response.json())
    .then(data => {
      document.getElementById("caseCount").textContent = data.cases;
      document.getElementById("feedbackCount").textContent = data.feedback;
    })
    .catch(error => console.error("Error loading counts:", error));
});
</script>

</body>
</html>
