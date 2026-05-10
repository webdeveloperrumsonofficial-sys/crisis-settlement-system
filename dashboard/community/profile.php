<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "community_member") {
    header("Location: ../../login.php");
    exit();
}
require_once("../../includes/config.php");

$user_id = $_SESSION["user_id"];
$fullname = $_SESSION["fullname"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile - Community Member</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f1f5f9; }
    .sidebar { min-height: 100vh; background-color: #134e4a; color: #fff; }
    .sidebar a { color: #d1fae5; text-decoration: none; }
    .sidebar a:hover { color: #fff; background: #0f766e; padding-left: 10px; border-left: 4px solid #fff; }
    .navbar { background-color: #0f766e; }
    .content { padding: 2rem; }
    .card { border-radius: 1rem; }
    .profile-avatar { width: 100px; height: 100px; object-fit: cover; }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <nav class="col-md-3 col-lg-2 d-md-block sidebar py-4 px-3">
      <h4 class="mb-4">Community Panel</h4>
      <ul class="nav flex-column">
        <li class="nav-item mb-2">
          <a class="nav-link" href="index.php"><i class="bi bi-house-door me-2"></i> Dashboard</a>
        </li>
        <li class="nav-item mb-2">
          <a class="nav-link" href="profile.php"><i class="bi bi-person-badge me-2"></i> My Profile</a>
        </li>
        <li class="nav-item mb-2">
          <a class="nav-link" href="#"><i class="bi bi-chat-dots me-2"></i> Submit Feedback</a>
        </li>
        <li class="nav-item mb-2">
          <a class="nav-link" href="index.php#report-case"><i class="bi bi-flag-fill me-2"></i> Report a Case</a>
        </li>
        <li class="nav-item mb-2">
          <a class="nav-link" href="#"><i class="bi bi-bell me-2"></i> Notifications</a>
        </li>
        <li class="nav-item mt-4">
          <a class="nav-link text-danger" href="../../logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
        </li>
      </ul>
    </nav>

    <!-- Main Content -->
    <main class="col-md-9 ms-sm-auto col-lg-10 content">
      <h2 class="mb-4">My Profile</h2>

      <?php
      $stmt = $conn->prepare("SELECT fullname, email, role, created_at FROM users WHERE id = ?");
      $stmt->bind_param("i", $user_id);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($row = $result->fetch_assoc()):
      ?>
      <!-- Profile Card -->
      <div class="card shadow-sm mb-4">
        <div class="card-body d-flex align-items-center">
          <img src="https://ui-avatars.com/api/?name=<?= urlencode($row['fullname']) ?>&background=0f766e&color=fff&size=100" class="rounded-circle profile-avatar me-4" alt="Profile Picture">
          <div>
            <h4 class="mb-1"><?= htmlspecialchars($row["fullname"]) ?></h4>
            <p class="mb-1 text-muted"><?= htmlspecialchars($row["email"]) ?></p>
            <p class="mb-1"><strong>Role:</strong> <?= htmlspecialchars($row["role"]) ?></p>
            <p><strong>Joined:</strong> <?= date("F j, Y", strtotime($row["created_at"])) ?></p>
          </div>
         <div class="ms-auto">
  <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
    <i class="bi bi-pencil-square me-1"></i> Edit Profile
  </button>

  <!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="POST" action="update_profile.php">
      <div class="modal-header">
        <h5 class="modal-title" id="editProfileModalLabel"><i class="bi bi-pencil-square me-2"></i>Edit Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="user_id" value="<?= $user_id ?>">
        <div class="mb-3">
          <label for="fullname" class="form-label">Full Name</label>
          <input type="text" class="form-control" id="fullname" name="fullname" value="<?= htmlspecialchars($row['fullname']) ?>" required>
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email address</label>
          <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success">Save Changes</button>
      </div>
    </form>
  </div>
</div>
</div>
        </div>
      </div>

      <!-- Submitted Cases -->
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-danger text-white">
          <h5><i class="bi bi-flag-fill me-2"></i> My Submitted Cases</h5>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-striped mb-0">
              <thead class="table-light">
                <tr>
                  <th>Date</th>
                  <th>Title</th>
                  <th>Location</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>2025-06-14</td>
                  <td>Contaminated Water Supply</td>
                  <td>Ogoni</td>
                  <td><span class="badge bg-warning text-dark">Pending</span></td>
                </tr>
                <tr>
                  <td>2025-06-10</td>
                  <td>Gas Leak Incident</td>
                  <td>Eleme</td>
                  <td><span class="badge bg-success">Resolved</span></td>
                </tr>
                <tr>
                  <td>2025-06-05</td>
                  <td>Illegal Oil Bunkering</td>
                  <td>Bonny</td>
                  <td><span class="badge bg-danger">Rejected</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Activity Log -->
      <div class="card shadow-sm mb-5">
        <div class="card-header bg-secondary text-white">
          <h5><i class="bi bi-clock-history me-2"></i> Activity Log</h5>
        </div>
        <div class="card-body">
          <ul class="list-group list-group-flush">
            <li class="list-group-item"><i class="bi bi-check-circle text-success me-2"></i>Submitted a case: <strong>Contaminated Water Supply</strong></li>
            <li class="list-group-item"><i class="bi bi-chat-dots text-primary me-2"></i>Provided feedback on sanitation project</li>
            <li class="list-group-item"><i class="bi bi-person-lines-fill text-info me-2"></i>Updated profile info</li>
            <li class="list-group-item"><i class="bi bi-flag text-warning me-2"></i>Reported: Illegal Oil Bunkering</li>
          </ul>
        </div>
      </div>

      <?php else: ?>
        <div class="alert alert-warning mt-3">User information not found.</div>
      <?php endif; ?>
    </main>
  </div>
</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
