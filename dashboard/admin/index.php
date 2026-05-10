<?php
require_once("../../includes/config.php");
session_start();

// Check session
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../../includes/login.php");
    exit();
}

// Initialize arrays
$members = $leaders = $cases = [];
$members = [];
$sql = "SELECT id, fullname, email FROM users WHERE TRIM(LOWER(role)) = 'community_member'";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    $members = $result->fetch_all(MYSQLI_ASSOC);
}

// Fetch traditional leaders
$sql = "SELECT id, fullname, contact FROM users WHERE TRIM(LOWER(role)) = 'leader'";
if ($stmt = $conn->prepare($sql)) {
    $stmt->execute();
    $result = $stmt->get_result();
    $leaders = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

// Fetch reported cases
$sql = "SELECT id, title, description, status, created_at FROM cases";
if ($stmt = $conn->prepare($sql)) {
    $stmt->execute();
    $result = $stmt->get_result();
    $cases = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

// Summary counts
$total_members = count($members);
$total_leaders = count($leaders);
$total_cases = count($cases);
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <nav class="col-md-3 bg-dark text-white p-4 min-vh-100">
      <h4>Admin Panel</h4>
      <ul class="nav flex-column mt-4">
        <li class="nav-item mb-2"><a class="nav-link text-white" href="#members"><i class="bi bi-people me-2"></i> Community Members</a></li>
        <li class="nav-item mb-2"><a class="nav-link text-white" href="#leaders"><i class="bi bi-person-badge me-2"></i> Traditional Leaders</a></li>
        <li class="nav-item mb-2"><a class="nav-link text-white" href="#cases"><i class="bi bi-clipboard me-2"></i> Reported Cases</a></li>
        <li class="nav-item mt-4"><a class="nav-link text-danger" href="../../includes/logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
      </ul>
    </nav>

    <!-- Main Content -->
    <main class="col-md-9 p-4">
      <h2 class="mb-4">Welcome Admin 🛡️</h2>

      <!-- Overview Section -->
      <div id="overview" class="row mb-4">
        <div class="col-md-4">
          <div class="card text-bg-primary mb-3">
            <div class="card-body">
              <h5 class="card-title">Total Cases</h5>
              <p class="card-text display-6"><?= $total_cases ?></p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-bg-success mb-3">
            <div class="card-body">
              <h5 class="card-title">Community Members</h5>
              <p class="card-text display-6"><?= $total_members ?></p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-bg-warning mb-3">
            <div class="card-body">
              <h5 class="card-title">Traditional Leaders</h5>
              <p class="card-text display-6"><?= $total_leaders ?></p>
            </div>
          </div>
        </div>
      </div>


      <a href="add_user.php" class="btn btn-success mb-3">
  <i class="bi bi-plus-circle me-1"></i> Add New User
</a>

      <!-- Community Members -->
      <section id="members" class="mb-5">
        <h4>Community Members</h4>
        <table class="table table-striped">
          <thead>
            <tr>
              <th>Full Name</th>
              <th>Email</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
           <?php if (!empty($members)) : ?>
  <?php foreach ($members as $member): ?>
    <tr>
      <td><?= htmlspecialchars($member['fullname']) ?></td>
      <td><?= htmlspecialchars($member['email']) ?></td>
      <td>
        <a href="edit_user.php?id=<?= $member['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    
    <a href="delete_user.php?id=<?= $member['id'] ?>" 
       class="btn btn-sm btn-danger"
       onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
      </td>
    </tr>
  <?php endforeach; ?>
<?php else: ?>
  <tr><td colspan="3" class="text-center text-muted">No community members found.</td></tr>
<?php endif; ?>
            
          </tbody>
        </table>
      </section>

      <!-- Traditional Leaders -->
      <section id="leaders" class="mb-5">
        <h4>Traditional Leaders</h4>
        <table class="table table-striped">
          <thead>
            <tr>
              <th>Full Name</th>
              <th>Contact</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($leaders)) : ?>
              <?php foreach ($leaders as $leader): ?>
                <tr>
                  <td><?= htmlspecialchars($leader['fullname']) ?></td>
                  <td><?= htmlspecialchars($leader['contact']) ?></td>
                  <td>
                     <a href="edit_user.php?id=<?= $leader['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                     
    <a href="delete_user.php?id=<?= $leader['id'] ?>" 
       class="btn btn-sm btn-danger"
       onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="3" class="text-center text-muted">No traditional leaders found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </section>

      <!-- Reported Cases -->
      <section id="cases">
        <h4>Reported Cases</h4>
        <table class="table table-striped">
          <thead>
            <tr>
              <th>Title</th>
              <th>Description</th>
              <th>Status</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($cases)) : ?>
              <?php foreach ($cases as $case): ?>
                <?php
                  $status = htmlspecialchars($case['status']);
                  $badgeColor = ($status === 'Resolved' || $status === 'Judged') ? 'success' :
                                ($status === 'Pending' ? 'warning text-dark' : 'danger');
                ?>
                <tr>
                  <td><?= htmlspecialchars($case['title']) ?></td>
                  <td><?= htmlspecialchars($case['description']) ?></td>
                  <td><span class="badge bg-<?= $badgeColor ?>"><?= $status ?></span></td>
                  <td><?= date("M j, Y", strtotime($case['created_at'])) ?></td>
                  <td>
                   
                    <a href="edit_case.php?id=<?= $case['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="delete_case.php?id=<?= $case['id'] ?>" 
   class="btn btn-sm btn-danger"
   onclick="return confirm('Are you sure you want to delete this case?');">Delete</a>
                  
                     <div class="d-flex justify-content-between align-items-center mb-2">
                        
                        <!-- Forward Case Button -->
                      <button class="btn btn-sm btn-primary" 
                              data-bs-toggle="modal" 
                              data-bs-target="#forwardModal" 
                              data-id="<?= $case['id'] ?>" 
                              data-title="<?= htmlspecialchars($case['title']) ?>" 
                              data-description="<?= htmlspecialchars($case['description']) ?>">
                        Report Case
                      </button>
                        </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="5" class="text-center text-muted">No reported cases found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </section>


     <!-- Forward Case Modal -->
<div class="modal fade" id="forwardModal" tabindex="-1" aria-labelledby="forwardModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="report_case.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="forwardModalLabel">Forward Case to Parastatals</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="case_id" id="caseId">

        <div class="mb-3">
          <label class="form-label">Case Title</label>
          <input type="text" class="form-control" id="caseTitle" readonly>
        </div>

        <div class="mb-3">
          <label class="form-label">Original Description</label>
          <textarea class="form-control" id="caseDescription" rows="4" readonly></textarea>
        </div>

        <div class="mb-3">
          <label for="admin_note" class="form-label">Your Note</label>
          <textarea name="admin_note" class="form-control" rows="4" placeholder="Add your note here..." required></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Forward to Parastatal</label>
          <select name="parastatal" class="form-select" required>
            <option value="">-- Select --</option>
            <option value="Police">Police</option>
            <option value="Court">Court</option>
            <option value="NSCDC">NSCDC</option>
            <option value="NDLEA">NDLEA</option>
            <option value="Human Rights Commission">Human Rights Commission</option>
            <option value="Social Welfare">Social Welfare</option>
          </select>
        </div>

      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary" type="submit">Send</button>
      </div>
    </form>
  </div>
</div>
    </main>

    <?php if (isset($_SESSION['report_success'])): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <?= $_SESSION['report_success'] ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  <?php unset($_SESSION['report_success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['report_error'])): ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= $_SESSION['report_error'] ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  <?php unset($_SESSION['report_error']); ?>
<?php endif; ?>
  </div>
</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const forwardModal = document.getElementById('forwardModal');
  forwardModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const caseId = button.getAttribute('data-id');
    const caseTitle = button.getAttribute('data-title');
    const caseDescription = button.getAttribute('data-description');

    forwardModal.querySelector('#caseId').value = caseId;
    forwardModal.querySelector('#caseTitle').value = caseTitle;
    forwardModal.querySelector('#caseDescription').value = caseDescription;
  });
</script>
</body>
</html>
