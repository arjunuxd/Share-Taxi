<?php
/**
 * register.php - User Registration Page
 * Share Taxi Application
 */
session_start();
require 'db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error   = '';
$success = '';

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // Basic validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = 'An account with this email already exists.';
        } else {
            // Hash password and insert user
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $phone, $hashed);

            if ($stmt->execute()) {
                // Redirect to login with success message
                header("Location: login.php?registered=1");
                exit();
            } else {
                $error = 'Registration failed. Please try again.';
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Share Taxi</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">🚕 Share<span>Taxi</span></a>
    <div class="ms-auto">
      <a href="login.php" class="nav-link d-inline text-white-50">Already have an account? <span style="color:var(--primary)">Login</span></a>
    </div>
  </div>
</nav>

<!-- REGISTER FORM -->
<div class="container">
  <div class="form-wrapper" style="max-width: 520px;">
    <div class="form-header">
      <div style="font-size:2.5rem; margin-bottom:12px;">🚕</div>
      <h2>Create Account</h2>
      <p>Join Share Taxi and start saving on every ride</p>
    </div>
    <div class="form-body">

      <?php if ($error): ?>
        <div class="alert-custom alert-error-custom">⚠️ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="register.php">
        <div class="mb-3">
          <label class="form-label" for="name">Full Name <span style="color:red">*</span></label>
          <input type="text" class="form-control" id="name" name="name"
                 value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                 placeholder="Ravi Kumar" required>
        </div>
        <div class="mb-3">
          <label class="form-label" for="email">Email Address <span style="color:red">*</span></label>
          <input type="email" class="form-control" id="email" name="email"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                 placeholder="you@example.com" required>
        </div>
        <div class="mb-3">
          <label class="form-label" for="phone">Phone Number</label>
          <input type="tel" class="form-control" id="phone" name="phone"
                 value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                 placeholder="9876543210">
        </div>
        <div class="mb-3">
          <label class="form-label" for="password">Password <span style="color:red">*</span></label>
          <input type="password" class="form-control" id="password" name="password"
                 placeholder="Minimum 6 characters" required>
        </div>
        <div class="mb-4">
          <label class="form-label" for="confirm_password">Confirm Password <span style="color:red">*</span></label>
          <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                 placeholder="Re-enter your password" required>
        </div>
        <button type="submit" class="btn-submit">Create Account →</button>
      </form>

      <p class="text-center mt-4" style="color:#888; font-size:0.9rem;">
        Already a member? <a href="login.php" style="color:var(--primary); font-weight:600;">Login here</a>
      </p>
    </div>
  </div>
</div>

<footer>
  <p>© <?= date('Y') ?> <span>ShareTaxi</span> 🚕</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
