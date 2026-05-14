<?php
/**
 * dashboard.php - User Dashboard
 * Share Taxi Application
 */
session_start();
require 'db.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user's rides (as driver)
$my_rides = $conn->prepare("
    SELECT r.*,
           (SELECT COUNT(*) FROM bookings b WHERE b.ride_id = r.id AND b.status='confirmed') AS total_booked
    FROM rides r
    WHERE r.driver_id = ?
    ORDER BY r.ride_date DESC, r.ride_time DESC
    LIMIT 10
");
$my_rides->bind_param("i", $user_id);
$my_rides->execute();
$rides_result = $my_rides->get_result();
$my_rides_list = [];
while ($row = $rides_result->fetch_assoc()) $my_rides_list[] = $row;
$my_rides->close();

// Fetch user's bookings (as passenger)
$my_bookings = $conn->prepare("
    SELECT b.*, r.from_location, r.to_location, r.ride_date, r.ride_time,
           r.price_per_seat, u.name AS driver_name
    FROM bookings b
    JOIN rides r ON b.ride_id = r.id
    JOIN users u ON r.driver_id = u.id
    WHERE b.passenger_id = ?
    ORDER BY b.booked_at DESC
    LIMIT 10
");
$my_bookings->bind_param("i", $user_id);
$my_bookings->execute();
$bookings_result = $my_bookings->get_result();
$my_bookings_list = [];
while ($row = $bookings_result->fetch_assoc()) $my_bookings_list[] = $row;
$my_bookings->close();

// Summary stats
$total_rides    = count($my_rides_list);
$total_bookings = count($my_bookings_list);
$total_saved    = array_sum(array_map(fn($b) => $b['seats_booked'] * $b['price_per_seat'], $my_bookings_list));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Share Taxi</title>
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
        <li class="nav-item"><a class="nav-link" href="add_ride.php">+ Add Ride</a></li>
        <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link btn-nav-cta px-3" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- DASH HEADER -->
<div class="dash-header">
  <div class="container">
    <h2>👋 Hello, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h2>
    <p>Here's your Share Taxi activity overview</p>
  </div>
</div>

<section class="section">
  <div class="container">

    <!-- STAT CARDS -->
    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <div class="stat-card">
          <div class="stat-number"><?= $total_rides ?></div>
          <div class="stat-label">Rides Posted</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stat-card">
          <div class="stat-number"><?= $total_bookings ?></div>
          <div class="stat-label">Rides Booked</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stat-card">
          <div class="stat-number">₹<?= number_format($total_saved, 0) ?></div>
          <div class="stat-label">Total Spent on Rides</div>
        </div>
      </div>
    </div>

    <div class="row g-4">

      <!-- MY POSTED RIDES -->
      <div class="col-lg-6">
        <div class="card h-100">
          <div class="card-header-custom d-flex justify-content-between align-items-center">
            <span>🚕 Rides I'm Offering</span>
            <a href="add_ride.php" style="color:var(--primary); font-size:0.85rem; font-weight:600; text-decoration:none;">+ Add</a>
          </div>
          <div class="card-body p-3">
            <?php if (count($my_rides_list) > 0): ?>
              <?php foreach ($my_rides_list as $i => $ride): ?>
                <div class="booking-row">
                  <div class="booking-num"><?= $i + 1 ?></div>
                  <div style="flex:1; min-width:0;">
                    <div style="font-weight:600; font-size:0.9rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                      <?= htmlspecialchars($ride['from_location']) ?> → <?= htmlspecialchars($ride['to_location']) ?>
                    </div>
                    <div style="font-size:0.82rem; color:#888; margin-top:3px;">
                      <?= date('d M', strtotime($ride['ride_date'])) ?> · <?= date('h:i A', strtotime($ride['ride_time'])) ?>
                      · <?= $ride['total_booked'] ?> booked
                    </div>
                  </div>
                  <span class="meta-pill" style="background:<?= $ride['status']==='active'?'#e8f5e9':'#fce4ec' ?>; color:<?= $ride['status']==='active'?'#2e7d32':'#c62828' ?>; font-size:0.78rem;">
                    <?= ucfirst($ride['status']) ?>
                  </span>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="text-center py-4">
                <div style="font-size:2.5rem;">🚖</div>
                <p style="color:#888; margin-top:10px; font-size:0.9rem;">No rides posted yet.</p>
                <a href="add_ride.php" class="btn-primary-custom" style="font-size:0.85rem; padding:8px 18px;">Post a Ride</a>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- MY BOOKINGS -->
      <div class="col-lg-6">
        <div class="card h-100">
          <div class="card-header-custom">🎫 My Bookings</div>
          <div class="card-body p-3">
            <?php if (count($my_bookings_list) > 0): ?>
              <?php foreach ($my_bookings_list as $i => $booking): ?>
                <div class="booking-row">
                  <div class="booking-num"><?= $i + 1 ?></div>
                  <div style="flex:1; min-width:0;">
                    <div style="font-weight:600; font-size:0.9rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                      <?= htmlspecialchars($booking['from_location']) ?> → <?= htmlspecialchars($booking['to_location']) ?>
                    </div>
                    <div style="font-size:0.82rem; color:#888; margin-top:3px;">
                      <?= date('d M', strtotime($booking['ride_date'])) ?> · <?= htmlspecialchars($booking['driver_name']) ?>
                      · <?= $booking['seats_booked'] ?> seat(s)
                    </div>
                  </div>
                  <span class="price-badge" style="font-size:0.8rem; padding:4px 10px;">
                    ₹<?= number_format($booking['seats_booked'] * $booking['price_per_seat'], 0) ?>
                  </span>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="text-center py-4">
                <div style="font-size:2.5rem;">🎫</div>
                <p style="color:#888; margin-top:10px; font-size:0.9rem;">No bookings yet.</p>
                <a href="ride.php" class="btn-primary-custom" style="font-size:0.85rem; padding:8px 18px;">Find a Ride</a>
              </div>
            <?php endif; ?>
          </div>
        </div>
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
