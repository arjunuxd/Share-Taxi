<?php
/**
 * book.php - Book a Ride Page
 * Share Taxi Application
 */
session_start();
require 'db.php';

// Must be logged in to book
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$ride_id = intval($_GET['ride_id'] ?? 0);
$error   = '';
$success = '';

if ($ride_id <= 0) {
    header("Location: ride.php");
    exit();
}

// Fetch ride details with driver info
$stmt = $conn->prepare("
    SELECT r.*, u.name AS driver_name, u.phone AS driver_phone
    FROM rides r
    JOIN users u ON r.driver_id = u.id
    WHERE r.id = ? AND r.status = 'active' AND r.ride_date >= CURDATE()
");
$stmt->bind_param("i", $ride_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: ride.php");
    exit();
}

$ride = $result->fetch_assoc();
$stmt->close();

// Prevent driver from booking their own ride
if ($ride['driver_id'] == $_SESSION['user_id']) {
    header("Location: ride.php");
    exit();
}

// Check if user already booked this ride
$check = $conn->prepare("SELECT id FROM bookings WHERE ride_id = ? AND passenger_id = ? AND status = 'confirmed'");
$check->bind_param("ii", $ride_id, $_SESSION['user_id']);
$check->execute();
$check->store_result();
$already_booked = ($check->num_rows > 0);
$check->close();

// Handle booking form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$already_booked) {
    $seats = intval($_POST['seats_booked'] ?? 1);

    if ($seats < 1 || $seats > $ride['seats_available']) {
        $error = "Invalid number of seats. Only {$ride['seats_available']} available.";
    } else {
        // Insert booking
        $stmt = $conn->prepare("INSERT INTO bookings (ride_id, passenger_id, seats_booked) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $ride_id, $_SESSION['user_id'], $seats);

        if ($stmt->execute()) {
            // Update available seats
            $new_seats = $ride['seats_available'] - $seats;
            $status    = ($new_seats <= 0) ? 'full' : 'active';

            $upd = $conn->prepare("UPDATE rides SET seats_available = ?, status = ? WHERE id = ?");
            $upd->bind_param("isi", $new_seats, $status, $ride_id);
            $upd->execute();
            $upd->close();

            $success = "Booking confirmed! 🎉 You've booked $seats seat(s).";
            $already_booked = true;
        } else {
            $error = "Booking failed. Please try again.";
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
  <title>Book Ride - Share Taxi</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">🚕 Share<span>Taxi</span></a>
    <div class="ms-auto d-flex gap-2">
      <a href="ride.php" class="nav-link text-white-50">← Back to Rides</a>
    </div>
  </div>
</nav>

<div class="dash-header">
  <div class="container">
    <h2>🎫 Book Your Seat</h2>
    <p>Confirm your ride details below</p>
  </div>
</div>

<section class="section">
  <div class="container" style="max-width: 650px;">

    <!-- RIDE SUMMARY CARD -->
    <div class="card mb-4">
      <div class="card-header-custom">🗺️ Ride Details</div>
      <div class="card-body p-4">
        <div class="ride-route mb-3" style="font-size: 1.3rem;">
          📍 <?= htmlspecialchars($ride['from_location']) ?>
          <span class="arrow">→</span>
          <?= htmlspecialchars($ride['to_location']) ?>
        </div>
        <div class="row g-3">
          <div class="col-6">
            <div class="meta-pill" style="display:inline-flex;">
              📅 <?= date('D, d M Y', strtotime($ride['ride_date'])) ?>
            </div>
          </div>
          <div class="col-6">
            <div class="meta-pill" style="display:inline-flex;">
              🕐 <?= date('h:i A', strtotime($ride['ride_time'])) ?>
            </div>
          </div>
          <div class="col-6">
            <div class="meta-pill" style="display:inline-flex;">
              🧑 <?= htmlspecialchars($ride['driver_name']) ?>
            </div>
          </div>
          <div class="col-6">
            <div class="meta-pill" style="display:inline-flex;">
              📞 <?= htmlspecialchars($ride['driver_phone'] ?? 'N/A') ?>
            </div>
          </div>
          <div class="col-6">
            <span class="seats-badge <?= $ride['seats_available'] <= 1 ? 'low' : '' ?>">
              💺 <?= $ride['seats_available'] ?> seat(s) available
            </span>
          </div>
          <div class="col-6">
            <span class="price-badge">₹<?= number_format($ride['price_per_seat'], 0) ?>/seat</span>
          </div>
        </div>
        <?php if (!empty($ride['notes'])): ?>
          <div class="mt-3" style="font-size:0.9rem; color:#666; background:#f8f9fa; padding:12px; border-radius:8px;">
            📝 <?= htmlspecialchars($ride['notes']) ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- BOOKING FORM -->
    <div class="card">
      <div class="card-header-custom">✅ Confirm Booking</div>
      <div class="card-body p-4">

        <?php if ($error): ?>
          <div class="alert-custom alert-error-custom">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
          <div class="alert-custom alert-success-custom"><?= $success ?></div>
          <p>Check your <a href="dashboard.php" style="color:var(--primary); font-weight:600;">dashboard</a> for booking details.</p>
        <?php elseif ($already_booked && !$success): ?>
          <div class="alert-custom alert-info-custom">ℹ️ You have already booked this ride.</div>
          <a href="dashboard.php" class="btn-primary-custom mt-2">View Dashboard</a>
        <?php else: ?>
          <form method="POST" action="book.php?ride_id=<?= $ride_id ?>" class="booking-form">
            <input type="hidden" id="maxSeats" value="<?= $ride['seats_available'] ?>">

            <div class="mb-4">
              <label class="form-label" for="seats_booked">Number of Seats</label>
              <input type="number" class="form-control" id="seats_booked" name="seats_booked"
                     value="1" min="1" max="<?= $ride['seats_available'] ?>" required>
              <div style="font-size:0.85rem; color:#888; margin-top:6px;">
                Max <?= $ride['seats_available'] ?> seat(s) — ₹<?= number_format($ride['price_per_seat'], 0) ?> per seat
              </div>
            </div>

            <!-- Dynamic total price -->
            <div style="background:#f8f9fa; border-radius:8px; padding:16px; margin-bottom:20px;">
              <div class="d-flex justify-content-between">
                <span style="color:#666;">Price per seat</span>
                <strong>₹<?= number_format($ride['price_per_seat'], 0) ?></strong>
              </div>
              <div class="d-flex justify-content-between mt-2">
                <span style="color:#666;">Seats</span>
                <strong id="displaySeats">1</strong>
              </div>
              <hr>
              <div class="d-flex justify-content-between">
                <span style="font-family:'Syne',sans-serif; font-weight:700;">Total</span>
                <span class="price-badge" id="totalPrice">₹<?= number_format($ride['price_per_seat'], 0) ?></span>
              </div>
            </div>

            <button type="submit" class="btn-submit">🎫 Confirm Booking</button>
          </form>
        <?php endif; ?>

      </div>
    </div>

  </div>
</section>

<footer>
  <p>© <?= date('Y') ?> <span>ShareTaxi</span> 🚕</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
<script>
  // Update total price dynamically
  const pricePerSeat = <?= $ride['price_per_seat'] ?>;
  const seatsInput   = document.getElementById('seats_booked');
  const totalEl      = document.getElementById('totalPrice');
  const seatsEl      = document.getElementById('displaySeats');

  if (seatsInput) {
    seatsInput.addEventListener('input', function () {
      const s = parseInt(this.value) || 1;
      if (seatsEl) seatsEl.textContent = s;
      if (totalEl) totalEl.textContent = '₹' + (s * pricePerSeat).toLocaleString('en-IN');
    });
  }
</script>
</body>
</html>
