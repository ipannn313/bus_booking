<?php
require '../db.php';
session_start();
if(!isset($_SESSION['admin_id'])) header('Location: index.php');
require '../includes/header.php';
$rows = $pdo->query("SELECT b.*, u.name as user_name, s.departure, r.origin, r.destination FROM bookings b JOIN users u ON b.user_id=u.id JOIN schedules s ON b.schedule_id=s.id JOIN routes r ON s.route_id=r.id ORDER BY b.created_at DESC")->fetchAll();
?>

<style>
  .bookings-header {
    background: linear-gradient(135deg, #2653ff, #1e3a8a);
    color: white;
    padding: 28px;
    border-radius: 14px;
    margin-bottom: 24px;
  }

  .bookings-header h2 {
    margin: 0 0 8px;
    font-size: 26px;
  }

  .bookings-header p {
    margin: 0;
    opacity: 0.9;
    font-size: 14px;
  }

  .bookings-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 12px;
  }

  .stat-item {
    background: rgba(255, 255, 255, 0.1);
    padding: 12px 16px;
    border-radius: 8px;
    backdrop-filter: blur(10px);
  }

  .stat-item strong {
    display: block;
    font-size: 20px;
    margin-bottom: 4px;
  }

  .stat-item span {
    display: block;
    font-size: 12px;
    opacity: 0.9;
  }

  .bookings-table-wrapper {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    border: 2px solid #f3f4f6;
    margin-top: 24px;
  }

  .bookings-table {
    width: 100%;
    border-collapse: collapse;
  }

  .bookings-table thead {
    background: linear-gradient(90deg, #f3f4f6, #f9fafb);
    border-bottom: 2px solid #e5e7eb;
  }

  .bookings-table th {
    padding: 14px 16px;
    text-align: left;
    font-weight: 700;
    color: #374151;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .bookings-table td {
    padding: 14px 16px;
    border-top: 1px solid #f3f4f6;
    font-size: 14px;
  }

  .bookings-table tbody tr:hover {
    background: #f9fafb;
  }

  .user-name {
    color: #0f172a;
    font-weight: 600;
  }

  .route-info {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #0f172a;
    font-weight: 500;
  }

  .route-info i {
    color: #6b7280;
    font-size: 16px;
  }

  .departure-time {
    color: #2653ff;
    font-weight: 600;
  }

  .seat-number {
    background: #f3f4f6;
    padding: 4px 8px;
    border-radius: 6px;
    font-weight: 600;
    color: #374151;
  }

  .price {
    font-weight: 700;
    color: #16a34a;
  }

  .status-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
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
    background: #f9fafb;
    border-radius: 12px;
    border: 2px dashed #e5e7eb;
    color: #6b7280;
  }

  .empty-state i {
    font-size: 36px;
    margin-bottom: 12px;
  }

  @media (max-width: 900px) {
    .bookings-stats {
      grid-template-columns: repeat(2, 1fr);
    }

    .bookings-table {
      font-size: 13px;
    }

    .bookings-table th,
    .bookings-table td {
      padding: 10px 12px;
    }
  }

  @media (max-width: 600px) {
    .bookings-stats {
      grid-template-columns: 1fr;
    }

    .bookings-table {
      font-size: 12px;
    }

    .bookings-table th,
    .bookings-table td {
      padding: 8px 10px;
    }
  }
</style>

<div class="bookings-header">
  <h2>All Bookings</h2>
  <p>View and manage all customer bookings</p>
</div>

<?php if(empty($rows)): ?>
  <div class="empty-state">
    <i class="bx bx-inbox"></i>
    <p>No bookings yet.</p>
  </div>
<?php else: ?>
  <div class="bookings-table-wrapper">
    <table class="bookings-table">
      <thead>
        <tr>
          <th>User</th>
          <th>Route</th>
          <th>Departure</th>
          <th>Seat</th>
          <th>Price</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($rows as $r): 
          $statusClass = 'status-' . strtolower($r['status']);
        ?>
          <tr>
            <td><span class="user-name"><?=$r['user_name']?></span></td>
            <td>
              <div class="route-info">
                <i class="bx bx-map-pin"></i>
                <strong><?=$r['origin']?></strong>
                <i class="bx bx-right-arrow-alt"></i>
                <strong><?=$r['destination']?></strong>
              </div>
            </td>
            <td><span class="departure-time"><?=date('M d, Y H:i', strtotime($r['departure']))?></span></td>
            <td><span class="seat-number"><?=$r['seat_number']?></span></td>
            <td><span class="price">RM <?=$r['price']?></span></td>
            <td><span class="status-badge <?=$statusClass?>"><?=ucfirst($r['status'])?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php require '../includes/footer.php'; ?>
