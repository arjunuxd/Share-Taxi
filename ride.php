<?php
/**
 * ride.php - View All Available Rides
 * Share Taxi Application
 */
session_start();
require 'db.php';

// Fetch all active upcoming rides with driver info
$query = "
    SELECT r.*, u.name AS driver_name, u.phone AS driver_phone,
           (SELECT COUNT(*) FROM bookings b WHERE b.ride_id = r.id AND b.status='confirmed') AS booked_seats
    FROM rides r
    JOIN users u ON r.driver_id = u.id
    WHERE r.status = 'active' AND r.ride_date >= CURDATE()
    ORDER BY r.ride_date ASC, r.ride_time ASC
";
$result = $conn->query($query);
$rides  = [];
while ($row = $result->fetch_assoc()) { $rides[] = $row; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Available Rides - Share Taxi</title>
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
        <li class="nav-item"><a class="nav-link active" href="ride.php">View Rides</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="add_ride.php">+ Add Ride</a></li>
          <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link btn-nav-cta px-3" href="logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link btn-nav-cta px-3" href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- PAGE HEADER -->
<div class="dash-header">
  <div class="container">
    <h2>🔍 Available Rides</h2>
    <p><?= count($rides) ?> ride<?= count($rides) !== 1 ? 's' : '' ?> available now</p>
  </div>
</div>

<!-- CONTENT -->
<section class="section">
  <div class="container">

    <!-- Search Bar -->
    <div class="mb-4">
      <input type="text" id="rideSearch" class="form-control" placeholder="🔍 Search by location (e.g. Andheri, Bandra...)">
    </div>

    <!-- Rides List -->
    <?php if (count($rides) > 0): ?>
      <div id="noRidesMsg" class="alert-custom alert-info-custom" style="display:none;">
        No rides match your search.
      </div>

      <?php foreach ($rides as $ride): ?>
        <div class="ride-card">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
              <div class="ride-route">
                📍 <?= htmlspecialchars($ride['from_location']) ?>
                <span class="arrow">→</span>
                <?= htmlspecialchars($ride['to_location']) ?>
              </div>
              <div class="ride-meta">
                <span class="meta-pill">📅 <?= date('D, d M Y', strtotime($ride['ride_date'])) ?></span>
                <span class="meta-pill">🕐 <?= date('h:i A', strtotime($ride['ride_time'])) ?></span>
                <span class="meta-pill">🧑 <?= htmlspecialchars($ride['driver_name']) ?></span>
                <?php if (!empty($ride['driver_phone']) && isset($_SESSION['user_id'])): ?>
                  <span class="meta-pill">📞 <?= htmlspecialchars($ride['driver_phone']) ?></span>
                <?php endif; ?>
                <span class="seats-badge <?= $ride['seats_available'] <= 1 ? 'low' : '' ?>">
                  💺 <?= $ride['seats_available'] ?> seat<?= $ride['seats_available'] > 1 ? 's' : '' ?> left
                </span>
              </div>
              <?php if (!empty($ride['notes'])): ?>
                <div class="mt-2" style="font-size:0.85rem; color:#888;">📝 <?= htmlspecialchars($ride['notes']) ?></div>
              <?php endif; ?>
            </div>
            <div class="d-flex flex-column align-items-end gap-2">
              <span class="price-badge">₹<?= number_format($ride['price_per_seat'], 0) ?>/seat</span>
              <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['user_id'] == $ride['driver_id']): ?>
                  <span class="meta-pill" style="background:#e3f2fd; color:#1565c0;">Your ride</span>
                <?php elseif ($ride['seats_available'] > 0): ?>
                  <a href="book.php?ride_id=<?= $ride['id'] ?>" class="btn-primary-custom" style="font-size:0.9rem; padding:8px 18px;">Book Seat</a>
                <?php else: ?>
                  <span class="meta-pill" style="background:#fce4ec; color:#c62828;">Fully Booked</span>
                <?php endif; ?>
              <?php else: ?>
                <a href="login.php" class="btn-primary-custom" style="font-size:0.9rem; padding:8px 18px;">Login to Book</a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="text-center py-5">
        <div style="font-size:4rem;">🚫</div>
        <h4 style="color:#555; margin-top:16px;">No rides available</h4>
        <p style="color:#888;">Be the first to offer a ride!</p>
        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="add_ride.php" class="btn-primary-custom mt-3">+ Add a Ride</a>
        <?php else: ?>
          <a href="register.php" class="btn-primary-custom mt-3">Get Started</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<footer>
  <p>© <?= date('Y') ?> <span>ShareTaxi</span> 🚕</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
