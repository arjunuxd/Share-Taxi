<?php
/**
 * add_ride.php - Add a New Ride
 * Share Taxi Application
 */
session_start();
require 'db.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error   = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $from      = trim($_POST['from_location'] ?? '');
    $to        = trim($_POST['to_location'] ?? '');
    $date      = $_POST['ride_date'] ?? '';
    $time      = $_POST['ride_time'] ?? '';
    $seats     = intval($_POST['seats_available'] ?? 0);
    $price     = floatval($_POST['price_per_seat'] ?? 0);
    $notes     = trim($_POST['notes'] ?? '');
    $driver_id = $_SESSION['user_id'];

    // Validate inputs
    if (empty($from) || empty($to) || empty($date) || empty($time)) {
        $error = 'Please fill in all required fields.';
    } elseif ($from === $to) {
        $error = 'Pickup and drop locations cannot be the same.';
    } elseif ($seats < 1 || $seats > 8) {
        $error = 'Seats must be between 1 and 8.';
    } elseif ($price <= 0) {
        $error = 'Price per seat must be greater than 0.';
    } elseif (strtotime($date) < strtotime(date('Y-m-d'))) {
        $error = 'Ride date cannot be in the past.';
    } else {
        // Insert new ride using prepared statement
        $stmt = $conn->prepare("
            INSERT INTO rides (driver_id, from_location, to_location, ride_date, ride_time, seats_available, price_per_seat, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        // i=int, s=string, d=double
        $stmt->bind_param("issssids", $driver_id, $from, $to, $date, $time, $seats, $price, $notes);

        if ($stmt->execute()) {
            $success = 'Ride added successfully! ✅';
            // Clear form
            $_POST = [];
        } else {
            $error = 'Failed to add ride. Please try again.';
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
  <title>Add Ride - Share Taxi</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">🚕 Share<span>Taxi</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="ride.php">View Rides</a></li>
        <li class="nav-item"><a class="nav-link active" href="add_ride.php">+ Add Ride</a></li>
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link btn-nav-cta px-3" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="dash-header">
  <div class="container">
    <h2>🚕 Offer a Ride</h2>
    <p>Share your taxi and split the cost with fellow commuters</p>
  </div>
</div>

<section class="section">
  <div class="container" style="max-width: 600px;">
    <div class="card">
      <div class="card-header-custom">📋 Ride Details</div>
      <div class="card-body p-4">

        <?php if ($error): ?>
          <div class="alert-custom alert-error-custom">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
          <div class="alert-custom alert-success-custom">
            <?= $success ?> <a href="ride.php" style="color:inherit; font-weight:700; text-decoration:underline;">View all rides →</a>
          </div>
        <?php endif; ?>

        <form method="POST" action="add_ride.php">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label" for="from_location">From (Pickup) <span style="color:red">*</span></label>
              <input type="text" class="form-control" id="from_location" name="from_location"
                     value="<?= htmlspecialchars($_POST['from_location'] ?? '') ?>"
                     placeholder="e.g. Andheri West" required>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="to_location">To (Drop) <span style="color:red">*</span></label>
              <input type="text" class="form-control" id="to_location" name="to_location"
                     value="<?= htmlspecialchars($_POST['to_location'] ?? '') ?>"
                     placeholder="e.g. Bandra Kurla Complex" required>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="ride_date">Date <span style="color:red">*</span></label>
              <input type="date" class="form-control" id="ride_date" name="ride_date"
                     value="<?= htmlspecialchars($_POST['ride_date'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="ride_time">Time <span style="color:red">*</span></label>
              <input type="time" class="form-control" id="ride_time" name="ride_time"
                     value="<?= htmlspecialchars($_POST['ride_time'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="seats_available">Seats Available <span style="color:red">*</span></label>
              <input type="number" class="form-control" id="seats_available" name="seats_available"
                     value="<?= htmlspecialchars($_POST['seats_available'] ?? '3') ?>"
                     min="1" max="8" required>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="price_per_seat">Price per Seat (₹) <span style="color:red">*</span></label>
              <input type="number" class="form-control" id="price_per_seat" name="price_per_seat"
                     value="<?= htmlspecialchars($_POST['price_per_seat'] ?? '') ?>"
                     min="1" step="0.01" placeholder="e.g. 100" required>
            </div>
            <div class="col-12">
              <label class="form-label" for="notes">Notes (optional)</label>
              <textarea class="form-control" id="notes" name="notes" rows="3"
                        placeholder="e.g. AC car, no smoking, highway route..."><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
              <button type="submit" class="btn-submit">🚕 Post Ride</button>
            </div>
          </div>
        </form>

      </div>
    </div>
  </div>
</section>

<footer>
  <p>© <?= date('Y') ?> <span>ShareTaxi</span> 🚕</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
