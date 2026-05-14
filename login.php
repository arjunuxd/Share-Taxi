<?php
/**
 * login.php - User Login Page
 * Share Taxi Application
 */
session_start();
require 'db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$success = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        // Prepared statement to fetch user by email
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verify password hash
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email']= $user['email'];

                header("Location: dashboard.php");
                exit();
            } else {
                $error = 'Incorrect password. Please try again.';
            }
        } else {
            $error = 'No account found with that email.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Share Taxi</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">🚕 Share<span>Taxi</span></a>
    <div class="ms-auto">
      <a href="register.php" class="nav-link d-inline text-white-50">Don't have an account? <span style="color:var(--primary)">Register</span></a>
    </div>
  </div>
</nav>

<!-- LOGIN FORM -->
<div class="container">
  <div class="form-wrapper">
    <div class="form-header">
      <div style="font-size:2.5rem; margin-bottom:12px;">👋</div>
      <h2>Welcome Back</h2>
      <p>Login to your Share Taxi account</p>
    </div>
    <div class="form-body">

      <!-- Error / Success Messages -->
      <?php if ($error): ?>
        <div class="alert-custom alert-error-custom">⚠️ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <?php if (isset($_GET['registered'])): ?>
        <div class="alert-custom alert-success-custom">✅ Account created! You can login now.</div>
      <?php endif; ?>

      <form method="POST" action="login.php">
        <div class="mb-3">
          <label class="form-label" for="email">Email Address</label>
          <input type="email" class="form-control" id="email" name="email"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                 placeholder="you@example.com" required>
        </div>
        <div class="mb-4">
          <label class="form-label" for="password">Password</label>
          <input type="password" class="form-control" id="password" name="password"
                 placeholder="Enter your password" required>
        </div>
        <button type="submit" class="btn-submit">Login →</button>
      </form>

      <p class="text-center mt-4" style="color:#888; font-size:0.9rem;">
        New here? <a href="register.php" style="color:var(--primary); font-weight:600;">Create an account</a>
      </p>

      <!-- Demo credentials hint -->
      <div style="background:#f8f9fa; border-radius:8px; padding:12px 16px; margin-top:16px; font-size:0.85rem; color:#888;">
        <strong style="color:#555;">Demo login:</strong> ravi@example.com / password123
      </div>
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
