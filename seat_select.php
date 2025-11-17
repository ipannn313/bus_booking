<?php
require 'db.php';
require 'includes/header.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$schedule_id = intval($_GET['schedule_id'] ?? 0);
if(!$schedule_id) { echo "<div class='card'>Invalid schedule</div>"; require 'includes/footer.php'; exit; }

$stmt = $pdo->prepare("SELECT s.*, r.origin, r.destination FROM schedules s JOIN routes r ON s.route_id=r.id WHERE s.id = ?");
$stmt->execute([$schedule_id]);
$sch = $stmt->fetch();
if(!$sch) { echo "<div class='card'>Schedule not found</div>"; require 'includes/footer.php'; exit; }

// get booked seats
$bs = $pdo->prepare("SELECT seat_number FROM bookings WHERE schedule_id = ?");
$bs->execute([$schedule_id]);
$booked = $bs->fetchAll(PDO::FETCH_COLUMN);

$max = 40; // only 40 seats
$columns = 2; // seats per side
?>
<div class="card">
  <h2>Select Seat — <?=$sch['origin']?> → <?=$sch['destination']?></h2>
  <p class="small">Departure: <?=$sch['departure']?> &nbsp; Provider: <?=$sch['provider']?> &nbsp; Price: RM <?=$sch['price']?></p>
  <form method="post" action="/bus_booking/api/book.php">
    <input type="hidden" name="schedule_id" value="<?=$schedule_id?>">

    <!-- Bus seats -->
    <div style="margin-top:12px; text-align:center;">
      <?php 
      $rows = ceil($max / ($columns*2)); // total rows
      for($r=1; $r<=$rows; $r++): ?>
        <div style="display:flex;justify-content:center;gap:10px;margin-bottom:8px;">

          <!-- Left side -->
          <?php for($c=1; $c<=$columns; $c++):
            $seatNumber = ($r-1)*($columns*2) + $c;
            if($seatNumber > $max) break;
            $seat = 'S'.$seatNumber;
            $is = in_array($seat, $booked);
          ?>
            <label style="display:block; text-align:center;">
              <input type="radio" name="seat" value="<?=$seat?>" <?= $is ? 'disabled' : '' ?> >
              <div class="card small seat-box" style="width:50px;<?= $is ? 'background:#f3f4f6;color:#9aa3b2;' : '' ?>">
                <?=$seat?> <?= $is ? '(Taken)' : '' ?>
              </div>
            </label>
          <?php endfor; ?>

          <!-- Aisle -->
          <div style="width:20px;"></div>

          <!-- Right side -->
          <?php for($c=1; $c<=$columns; $c++):
            $seatNumber = ($r-1)*($columns*2) + $columns + $c;
            if($seatNumber > $max) break;
            $seat = 'S'.$seatNumber;
            $is = in_array($seat, $booked);
          ?>
            <label style="display:block; text-align:center;">
              <input type="radio" name="seat" value="<?=$seat?>" <?= $is ? 'disabled' : '' ?> >
              <div class="card small seat-box" style="width:50px;<?= $is ? 'background:#f3f4f6;color:#9aa3b2;' : '' ?>">
                <?=$seat?> <?= $is ? '(Taken)' : '' ?>
              </div>
            </label>
          <?php endfor; ?>

        </div>
      <?php endfor; ?>
    </div>

    <style>
      .seat-box {
        transition: transform 0.2s ease, box-shadow 0.2s ease !important;
      }

      .seat-box:not([style*="background:#f3f4f6"]):hover {
        transform: scale(1.1) translateY(-6px);
        box-shadow: 0 12px 24px rgba(38, 83, 255, 0.2) !important;
      }
    </style>

    <div style="margin-top:12px; text-align:center;">
      <button class="btn" type="submit">Book Now — RM <?=$sch['price']?></button>
    </div>
  </form>
</div>

<?php require 'includes/footer.php'; ?>

