<?php
session_start();
require_once("../../includes/config.php");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "leader") {
    header("Location: ../../login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$fullname = $_SESSION["fullname"];



// Fetch leader profile info

$user_id = $_SESSION["user_id"];
$profile_stmt = $conn->prepare("SELECT fullname, contact FROM users WHERE id = ?");
$profile_stmt->bind_param("i", $user_id);
$profile_stmt->execute();
$profile_result = $profile_stmt->get_result()->fetch_assoc();
$profile_stmt->close();

// Fetch all cases
$case_stmt = $conn->prepare("SELECT cases.*, users.fullname AS reporter FROM cases JOIN users ON cases.user_id = users.id ORDER BY created_at DESC");
$case_stmt->execute();
$cases = $case_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Leader Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f0f4f8;
      font-family: 'Segoe UI', sans-serif;
    }
    .sidebar {
      background-color: #0f4c5c;
      min-height: 100vh;
      color: #fff;
    }
    .sidebar .nav-link {
      color: #d1f2eb;
      font-weight: 500;
    }
    .sidebar .nav-link:hover {
      background-color: #126e82;
      border-radius: 6px;
      padding-left: 12px;
    }
    .card {
      border: none;
      box-shadow: 0 0 10px rgba(0,0,0,0.07);
      border-radius: 12px;
    }
    .btn-action {
      border: none;
      padding: 6px 12px;
      border-radius: 6px;
      transition: 0.2s ease-in-out;
    }
    .btn-action:hover {
      transform: scale(1.05);
    }
    .btn-judge {
      background-color: #16a34a;
      color: #fff;
    }
    .btn-reject {
      background-color: #dc2626;
      color: #fff;
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <nav class="col-md-3 sidebar py-4 px-3">
      <h4 class="mb-4">👑 Traditional Leader</h4>
      <ul class="nav flex-column">
        <li class="nav-item mb-2"><a class="nav-link" href="#cases"><i class="bi bi-list-task me-2"></i>Case List</a></li>
        <li class="nav-item mb-2"><a class="nav-link" href="#profile"><i class="bi bi-person me-2"></i>Profile</a></li>
        <li class="nav-item mt-4"><a class="nav-link text-danger" href="../../includes/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
      </ul>
    </nav>

    <!-- Main Content -->
    <main class="col-md-9 p-4">
      <h2 class="mb-4 text-dark">Welcome, <?= htmlspecialchars($fullname) ?> 👋</h2>

      <!-- Case Table -->

                <?php if (isset($_SESSION["success"])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $_SESSION["success"]; unset($_SESSION["success"]); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if (isset($_SESSION["error"])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $_SESSION["error"]; unset($_SESSION["error"]); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

      <div class="card mb-5" id="cases">
        <div class="card-header bg-info text-white">
          <h5 class="mb-0"><i class="bi bi-flag-fill me-2"></i> Reported Cases</h5>
        </div>
        <div class="card-body table-responsive">
          <table class="table table-bordered align-middle">
            <thead class="table-light">
              <tr>
                <th>Date</th>
                <th>Title</th>
                <th>Description</th>
                <th>Reporter</th>
                <th>Status</th>
                <th class="text-center">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($cases): foreach ($cases as $case): ?>
              <tr>
                <td><?= date("M j, Y", strtotime($case["created_at"])) ?></td>
                <td><?= htmlspecialchars($case["title"]) ?></td>
                <td><?= htmlspecialchars($case["description"]) ?></td>
                <td><?= htmlspecialchars($case["reporter"]) ?></td>
                <td>
                  <span class="badge bg-<?= 
                    $case["status"] === 'Judged' ? 'success' :
                    ($case["status"] === 'Pending' ? 'warning text-dark' : 'danger') ?>">
                    <?= htmlspecialchars($case["status"]) ?>
                  </span>
                </td>
                <td class="text-center">
                  <div class="d-flex justify-content-center gap-2">
                    <form method="POST" action="update_case_status.php">
                      <input type="hidden" name="case_id" value="<?= $case['id'] ?>">
                      <input type="hidden" name="status" value="Judged">
                      <button class="btn btn-action btn-judge" title="Mark as Judged"><i class="bi bi-check-circle-fill"></i></button>
                    </form>
                    <form method="POST" action="update_case_status.php">
                      <input type="hidden" name="case_id" value="<?= $case['id'] ?>">
                      <input type="hidden" name="status" value="Rejected">
                      <button class="btn btn-action btn-reject" title="Reject Case"><i class="bi bi-x-circle-fill"></i></button>
                    </form>
                     <!-- Delete -->
  <form method="POST" action="delete_case.php">
    <input type="hidden" name="case_id" value="<?= $case['id'] ?>">
    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this case?')">Delete</button>
  </form>
                  </div>
                </td>
              </tr>
              <?php endforeach; else: ?>
                <tr><td colspan="6" class="text-center text-muted">No cases reported yet.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Profile Section -->
      <div class="card" id="profile">
        <div class="card-header bg-teal text-white" style="background-color: #0f766e;">
          <h5 class="mb-0"><i class="bi bi-person-lines-fill me-2"></i> My Profile</h5>
        </div>
        <div class="card-body">
          <form method="POST" action="update_profile.php">
            <div class="mb-3">
              <label for="fullname" class="form-label">Full Name</label>
             <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($profile_result['fullname']) ?>" required>
            </div>
            <div class="mb-3">
              <label for="contact" class="form-label">Contact</label>
              <input type="text" name="contact" class="form-control" value="<?= htmlspecialchars($profile_result['contact']) ?>" required>
            </div>
            <button type="submit" class="btn btn-info text-white"><i class="bi bi-save me-1"></i>Update Profile</button>
          </form>
        </div>
      </div>

    </main>
    <?php if (isset($_SESSION["success"])): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <?= $_SESSION["success"]; unset($_SESSION["success"]); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<?php if (isset($_SESSION["error"])): ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= $_SESSION["error"]; unset($_SESSION["error"]); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>
  </div>
</div>







<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  setTimeout(() => {
    const alert = document.querySelector(".alert");
    if (alert) {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
      bsAlert.close();
    }
  }, 5000);
</script>
</body>
</html>
