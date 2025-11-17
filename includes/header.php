<?php
// header.php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Bus Booking</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/bus_booking/assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <header class="topbar">
    <div class="container">
      <a class="brand" href="/bus_booking/index.php">
        <span class="brand-logo"><i class="bx bx-bus" aria-hidden="true"></i></span>
        <span class="brand-text">BusBooking</span>
      </a>
      <nav class="topnav">
        <?php if(isset($_SESSION['user_id'])): ?>
          <a href="/bus_booking/booking.php">Booking</a>
          <a href="/bus_booking/admin/index.php">Admin</a>
          <a href="/bus_booking/logout.php">Logout</a>
          <a href="/bus_booking/profile.php" title="Profile"><i class="bx bx-user-circle"></i></a>
        <?php else: ?>
          <a href="/bus_booking/login.php">Login</a>
          <a href="/bus_booking/register.php">Register</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main class="container">
