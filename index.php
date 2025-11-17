<?php
require 'db.php';
require 'includes/header.php';
?>
<div class="card">
  <h1>Welcome <?php echo $_SESSION['user_name'] ?? 'Guest'; ?></h1>
  <p class="small">Book buses across Malaysia — quick and easy.</p>
  <!-- Promo strip: horizontally scrollable set of cards -->
  <section class="promo-strip" aria-label="Promotions">
    <div class="promo-track">
      <a class="promo-card" href="#">
        <span class="promo-badge">Cultural</span>
        <h4>Unity in Diversity</h4>
        <div class="promo-visual" style="background-image: url('/bus_booking/assets/images/budak.jpeg');"></div>
      </a>
      <a class="promo-card" href="#">
        <span class="promo-badge">Historical</span>
        <h4>First Prime Minister</h4>
        <div class="promo-visual" style="background-image: url('/bus_booking/assets/images/man.jpeg');"></div>
      </a>
      <a class="promo-card" href="#">
        <span class="promo-badge">Cultural</span>
        <h4>Enggang Heritage Site</h4>
        <p class="small">Rich cultural experience</p>
        <div class="promo-visual" style="background-image: url('/bus_booking/assets/images/enggang.jpeg');"></div>
      </a>
      <a class="promo-card" href="#">
        <span class="promo-badge">Iconic</span>
        <h4>KLCC Twin Towers</h4>
        <p class="small">Must-see landmark</p>
        <div class="promo-visual" style="background-image: url('/bus_booking/assets/images/klcc.jpeg');"></div>
      </a>
      <a class="promo-card" href="#">
        <span class="promo-badge">Historical</span>
        <h4>Merdeka Celebration</h4>
        <div class="promo-visual" style="background-image: url('/bus_booking/assets/images/merdeka.jpeg');"></div>
      </a>
      <a class="promo-card" href="#">
        <span class="promo-badge">Nature</span>
        <h4>Bunga Raya Nature Park</h4>
        <p class="small">Experience the wild</p>
        <div class="promo-visual" style="background-image: url('/bus_booking/assets/images/bungaraya.jpeg');"></div>
      </a>
      <a class="promo-card" href="#">
        <span class="promo-badge">Island</span>
        <h4>Ferry Island Tour</h4>
        <p class="small">Tropical paradise awaits</p>
        <div class="promo-visual" style="background-image: url('/bus_booking/assets/images/feri.jpeg');"></div>
      </a>
    </div>
  </section>
  <div class="grid">
    <div class="card">
      <h3>Book a bus</h3>
      <p class="small">Choose route and seats</p>
      <a class="btn" href="booking.php">Start Booking</a>
    </div>
    <div class="card">
      <h3>Profile & History</h3>
      <p class="small">See bookings and manage account</p>
      <a class="btn" href="profile.php">View Profile</a>
    </div>
    <div class="card">
      <h3>Help</h3>
      <p class="small">Contact support</p>
    </div>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
