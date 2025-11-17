<?php
require '../db.php';
session_start();
if(!isset($_SESSION['admin_id'])) header('Location: index.php');
require '../includes/header.php';

$routes = $pdo->query("SELECT id, CONCAT(origin,' - ',destination) as name FROM routes")->fetchAll();

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_sched'])){
  $rid = $_POST['route_id']; $departure = $_POST['departure']; $provider = $_POST['provider'];
  $max = intval($_POST['max_seats']); $price = floatval($_POST['price']);
  $ins = $pdo->prepare("INSERT INTO schedules (route_id,departure,provider,max_seats,price) VALUES (?,?,?,?,?)");
  $ins->execute([$rid,$departure,$provider,$max,$price]);
  header('Location: schedules.php'); exit;
}
$scheds = $pdo->query("SELECT s.*, r.origin, r.destination FROM schedules s JOIN routes r ON r.id=s.route_id ORDER BY s.departure DESC")->fetchAll();
?>

<style>
  .schedules-header {
    background: linear-gradient(135deg, #2653ff, #1e3a8a);
    color: white;
    padding: 28px;
    border-radius: 14px;
    margin-bottom: 24px;
  }

  .schedules-header h2 {
    margin: 0 0 8px;
    font-size: 26px;
  }

  .schedules-header p {
    margin: 0;
    opacity: 0.9;
    font-size: 14px;
  }

  .add-schedule-card {
    background: white;
    border: 2px solid #e5e7eb;
    border-radius: 14px;
    padding: 28px;
    margin-bottom: 28px;
  }

  .add-schedule-card h3 {
    margin: 0 0 18px;
    font-size: 18px;
    color: #0f172a;
  }

  .form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 14px;
    margin-bottom: 14px;
  }

  .form-grid input,
  .form-grid select {
    padding: 11px 13px !important;
    font-size: 14px !important;
  }

  .add-schedule-card .btn {
    padding: 11px 20px;
    font-size: 14px;
    font-weight: 600;
  }

  .schedules-list {
    margin-top: 28px;
  }

  .schedules-list h3 {
    margin: 0 0 18px;
    font-size: 18px;
    color: #0f172a;
  }

  .schedules-table-wrapper {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    border: 2px solid #f3f4f6;
  }

  .schedules-table {
    width: 100%;
    border-collapse: collapse;
  }

  .schedules-table thead {
    background: linear-gradient(90deg, #f3f4f6, #f9fafb);
    border-bottom: 2px solid #e5e7eb;
  }

  .schedules-table th {
    padding: 14px 16px;
    text-align: left;
    font-weight: 700;
    color: #374151;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .schedules-table td {
    padding: 14px 16px;
    border-top: 1px solid #f3f4f6;
    font-size: 14px;
  }

  .schedules-table tbody tr:hover {
    background: #f9fafb;
  }

  .schedule-route {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #0f172a;
    font-weight: 500;
  }

  .schedule-route i {
    color: #6b7280;
    font-size: 16px;
  }

  .schedule-time {
    color: #2653ff;
    font-weight: 600;
  }

  .schedule-provider {
    color: #6b7280;
  }

  .schedule-price {
    font-weight: 700;
    color: #16a34a;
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
    .form-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 600px) {
    .form-grid {
      grid-template-columns: 1fr;
    }

    .schedules-table {
      font-size: 13px;
    }

    .schedules-table th,
    .schedules-table td {
      padding: 10px 12px;
    }
  }
</style>

<div class="schedules-header">
  <h2>Manage Schedules</h2>
  <p>Create and manage bus schedules</p>
</div>

<div class="add-schedule-card">
  <h3>Add New Schedule</h3>
  <form method="post">
    <div class="form-grid">
      <select name="route_id" class="input" required>
        <option value="">Select route</option>
        <?php foreach($routes as $r): ?><option value="<?=$r['id']?>"><?=$r['name']?></option><?php endforeach; ?>
      </select>
      <input class="input" name="departure" type="datetime-local" required>
      <input class="input" name="provider" placeholder="Provider name" required>
      <input class="input" name="max_seats" type="number" value="40" required>
      <input class="input" name="price" type="number" step="0.01" placeholder="Price (RM)" required>
    </div>
    <button class="btn" name="add_sched" type="submit">Add Schedule</button>
  </form>
</div>

<div class="schedules-list">
  <h3>All Schedules</h3>
  <?php if(empty($scheds)): ?>
    <div class="empty-state">
      <i class="bx bx-calendar-check"></i>
      <p>No schedules created yet. Add your first schedule above!</p>
    </div>
  <?php else: ?>
    <div class="schedules-table-wrapper">
      <table class="schedules-table">
        <thead>
          <tr>
            <th>Route</th>
            <th>Departure</th>
            <th>Provider</th>
            <th>Seats</th>
            <th>Price</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($scheds as $s): ?>
            <tr>
              <td>
                <div class="schedule-route">
                  <i class="bx bx-map-pin"></i>
                  <strong><?=$s['origin']?></strong>
                  <i class="bx bx-right-arrow-alt"></i>
                  <strong><?=$s['destination']?></strong>
                </div>
              </td>
              <td><span class="schedule-time"><?=date('M d, Y H:i', strtotime($s['departure']))?></span></td>
              <td><span class="schedule-provider"><?=$s['provider']?></span></td>
              <td><?=$s['max_seats']?></td>
              <td><span class="schedule-price">RM <?=$s['price']?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php require '../includes/footer.php'; ?>
