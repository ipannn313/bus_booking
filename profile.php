<?php
require 'db.php';
require 'includes/header.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$uid = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT b.*, s.departure, r.origin, r.destination FROM bookings b JOIN schedules s ON b.schedule_id=s.id JOIN routes r ON s.route_id=r.id WHERE b.user_id = ? ORDER BY b.created_at DESC");
$stmt->execute([$uid]); $bookings = $stmt->fetchAll();
?>

<style>
  .profile-header {
    background: #f0f4ff;
    color: #0f172a;
    padding: 24px 28px;
    border-radius: 14px;
    border: 2px solid #e0e7ff;
    margin-bottom: 28px;
    display: flex;
    align-items: center;
    gap: 20px;
  }

  .profile-avatar {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: #e5e7eb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    color: #6b7280;
    flex-shrink: 0;
  }

  .profile-info h2 {
    margin: 0 0 4px;
    font-size: 20px;
  }

  .profile-info p {
    margin: 0;
    color: #6b7280;
    font-size: 14px;
  }

  .booking-cards {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 18px;
    margin-top: 18px;
  }

  .booking-card {
    background: #f8fafc;
    border: none;
    border-radius: 14px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    transition: all 0.2s ease;
  }

  .booking-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
  }

  .booking-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 14px;
  }

  .booking-route-icon {
    font-size: 24px;
    color: #2653ff;
  }

  .booking-route {
    font-weight: 700;
    color: #0f172a;
    font-size: 15px;
  }

  .booking-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 14px;
    padding-top: 12px;
    border-top: 1px solid #e0e7ff;
  }

  .detail-item {
    font-size: 13px;
  }

  .detail-label {
    color: #6b7280;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    display: block;
    margin-bottom: 4px;
  }

  .detail-value {
    color: #0f172a;
    font-weight: 600;
  }

  .booking-price {
    font-size: 14px;
    color: #2653ff;
    font-weight: 700;
  }

  .booking-status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    margin-top: 12px;
  }

  .status-confirmed {
    background: #d1fae5;
    color: #065f46;
  }

  .status-pending {
    background: #fef3c7;
    color: #92400e;
  }

  .status-cancelled {
    background: #fee2e2;
    color: #991b1b;
  }

  .empty-state {
    text-align: center;
    padding: 48px 28px;
    background: linear-gradient(135deg, #f0f4ff, #f8fafc);
    border-radius: 14px;
    border: 2px dashed #e0e7ff;
  }

  .empty-state i {
    font-size: 48px;
    color: #cbd5e1;
    margin-bottom: 12px;
  }

  .empty-state h3 {
    color: #6b7280;
    margin: 0 0 8px;
  }

  .empty-state p {
    color: #9ca3af;
    margin: 0;
  }

  .empty-state a {
    display: inline-block;
    margin-top: 14px;
  }

  @media (max-width: 600px) {
    .profile-header {
      flex-direction: column;
      text-align: center;
    }

    .booking-cards {
      grid-template-columns: 1fr;
    }

    .booking-details {
      grid-template-columns: 1fr;
    }
  }
</style>

<div class="profile-header">
  <div class="profile-avatar">
    <i class="bx bx-user-circle"></i>
  </div>
  <div class="profile-info">
    <h2><?=$_SESSION['user_name']?></h2>
    <p>Welcome back! Check your booking history below.</p>
  </div>
</div>

<div class="card">
  <h3 style="margin-top: 0;">Booking History</h3>
  
  <?php if(!$bookings): ?>
    <div class="empty-state">
      <i class="bx bx-inbox"></i>
      <h3>No Bookings Yet</h3>
      <p>You haven't made any bookings. Start exploring buses now!</p>
      <a href="/bus_booking/booking.php" class="btn">Book a Bus</a>
    </div>
  <?php else: ?>
    <div class="booking-cards">
      <?php foreach($bookings as $b): 
        $statusClass = 'status-' . strtolower($b['status']);
      ?>
        <div class="booking-card">
          <div class="booking-header">
            <i class="bx bx-bus booking-route-icon"></i>
            <div class="booking-route"><?=$b['origin']?> → <?=$b['destination']?></div>
          </div>
          
          <div class="booking-details">
            <div class="detail-item">
              <span class="detail-label">Departure</span>
              <span class="detail-value"><?=$b['departure']?></span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Seat</span>
              <span class="detail-value"><?=$b['seat_number']?></span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Price</span>
              <span class="booking-price">RM <?=$b['price']?></span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Booking Date</span>
              <span class="detail-value"><?=date('M d, Y', strtotime($b['created_at']))?></span>
            </div>
          </div>
          
          <span class="booking-status <?=$statusClass?>">
            <?=ucfirst($b['status'])?>
          </span>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>
