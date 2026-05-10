<!-- register.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register | ICT-Assisted Crisis Settlement</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(to right, #134e4a, #0f766e);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      border: none;
      border-radius: 1rem;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card p-4 bg-white">
          <h3 class="text-center mb-4">Create an Account</h3>

          <!-- Registration Form -->
          <form action="includes/register_process.php" method="POST">

            <div class="mb-3">
              <label for="fullname" class="form-label">Full Name</label>
              <input type="text" name="fullname" id="fullname" class="form-control" required>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" name="email" id="email" class="form-control" required>
            </div>

            <div class="mb-3">
              <label for="phone" class="form-label">Phone Number</label>
              <input type="tel" name="phone" id="phone" class="form-control" required>
            </div>

            <div class="mb-3">
              <label for="role" class="form-label">Select Role</label>
              <select name="role" id="role" class="form-select" required>
                <option value="">-- Choose --</option>
                <option value="admin">Admin</option>
                <option value="community_member">Community Member</option>
                <option value="youth">Youth Representative</option>
                <option value="leader">Traditional Leader</option>
                <option value="ngo">NGO/Stakeholder</option>
              </select>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Register</button>
            </div>

            <p class="text-center mt-3">Already have an account? <a href="login.php">Login here</a></p>
          </form>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
