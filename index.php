<?php
/**
 * index.php - Home Page
 * Share Taxi Application
 */
session_start();
require 'db.php';

// Fetch ride statistics for the hero section
$stats = [];
$res = $conn->query("SELECT COUNT(*) as total_rides FROM rides WHERE status='active'");
$stats['rides'] = $res->fetch_assoc()['total_rides'];

$res = $conn->query("SELECT COUNT(*) as total_users FROM users");
$stats['users'] = $res->fetch_assoc()['total_users'];

$res = $conn->query("SELECT COUNT(*) as total_bookings FROM bookings WHERE status='confirmed'");
$stats['bookings'] = $res->fetch_assoc()['total_bookings'];

// Fetch latest 3 available rides for preview
$rides_query = "
    SELECT r.*, u.name AS driver_name
    FROM rides r
    JOIN users u ON r.driver_id = u.id
    WHERE r.status = 'active' AND r.ride_date >= CURDATE()
    ORDER BY r.ride_date ASC, r.ride_time ASC
    LIMIT 3
";
$rides_result = $conn->query($rides_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Share Taxi - Ride Together, Save Together</title>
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

<!-- HERO -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <h1>Ride Together,<br><span>Save Together.</span></h1>
        <p>Share your taxi with fellow commuters going the same way. Split the cost, reduce traffic, and make new friends on every trip.</p>
        <div class="d-flex flex-wrap gap-3">
          <a href="ride.php" class="btn-primary-custom">Find a Ride</a>
          <?php if (isset($_SESSION['user_id'])): ?>
            <a href="add_ride.php" class="btn-outline-custom">Offer a Ride</a>
          <?php else: ?>
            <a href="register.php" class="btn-outline-custom">Get Started</a>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-5 text-center">
        <div class="hero-emoji">🚖</div>
      </div>
    </div>
  </div>
</section>

<!-- STATS -->
<section style="background: white; padding: 40px 0; border-bottom: 1px solid #f0f0f0;">
  <div class="container">
    <div class="row g-4 text-center">
      <div class="col-4">
        <div class="stat-number"><?= $stats['rides'] ?>+</div>
        <div class="stat-label">Active Rides</div>
      </div>
      <div class="col-4">
        <div class="stat-number"><?= $stats['users'] ?>+</div>
        <div class="stat-label">Commuters</div>
      </div>
      <div class="col-4">
        <div class="stat-number"><?= $stats['bookings'] ?>+</div>
        <div class="stat-label">Bookings Made</div>
      </div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="section">
  <div class="container">
    <h2 class="section-title text-center">How It Works</h2>
    <p class="section-sub text-center">Three simple steps to start sharing rides</p>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="step-card">
          <span class="step-icon">📝</span>
          <div class="step-title">Register & Login</div>
          <p class="step-desc">Create your free account in seconds and join our community of smart commuters.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="step-card">
          <span class="step-icon">🔍</span>
          <div class="step-title">Find or Offer a Ride</div>
          <p class="step-desc">Browse available rides or post your own route — set the price and available seats.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="step-card">
          <span class="step-icon">🤝</span>
          <div class="step-title">Book & Go</div>
          <p class="step-desc">Confirm your seat, meet your co-riders, and enjoy a cheaper, greener commute.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- AVAILABLE RIDES PREVIEW -->
<section class="section" style="background: white;">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
      <div>
        <h2 class="section-title">Available Rides</h2>
        <p class="section-sub mb-0">Upcoming shared taxis near you</p>
      </div>
      <a href="ride.php" class="btn-primary-custom">See All Rides</a>
    </div>

    <?php if ($rides_result->num_rows > 0): ?>
      <?php while ($ride = $rides_result->fetch_assoc()): ?>
        <div class="ride-card">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
              <div class="ride-route">
                <?= htmlspecialchars($ride['from_location']) ?>
                <span class="arrow">→</span>
                <?= htmlspecialchars($ride['to_location']) ?>
              </div>
              <div class="ride-meta mt-2">
                <span class="meta-pill">📅 <?= date('D, d M', strtotime($ride['ride_date'])) ?></span>
                <span class="meta-pill">🕐 <?= date('h:i A', strtotime($ride['ride_time'])) ?></span>
                <span class="meta-pill">👤 <?= htmlspecialchars($ride['driver_name']) ?></span>
                <span class="seats-badge <?= $ride['seats_available'] <= 1 ? 'low' : '' ?>">
                  <?= $ride['seats_available'] ?> seat<?= $ride['seats_available'] > 1 ? 's' : '' ?> left
                </span>
              </div>
            </div>
            <div class="d-flex flex-column align-items-end gap-2">
              <span class="price-badge">₹<?= number_format($ride['price_per_seat'], 0) ?>/seat</span>
              <?php if (isset($_SESSION['user_id'])): ?>
                <a href="book.php?ride_id=<?= $ride['id'] ?>" class="btn-primary-custom" style="font-size:0.9rem; padding:8px 18px;">Book Now</a>
              <?php else: ?>
                <a href="login.php" class="btn-primary-custom" style="font-size:0.9rem; padding:8px 18px;">Login to Book</a>
              <?php endif; ?>
            </div>
          </div>
          <?php if (!empty($ride['notes'])): ?>
            <div class="mt-2" style="font-size:0.85rem; color: #888;">📝 <?= htmlspecialchars($ride['notes']) ?></div>
          <?php endif; ?>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="text-center py-5">
        <div style="font-size:3rem;">🚫</div>
        <p style="color:#888; margin-top:12px;">No rides available right now. <a href="add_ride.php">Add one!</a></p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <p>© <?= date('Y') ?> <span>ShareTaxi</span> — Ride smart. Save more. 🚕</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
