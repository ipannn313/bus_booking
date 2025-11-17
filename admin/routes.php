<?php
require '../db.php';
session_start();
if(!isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
require '../includes/header.php';

// Add route
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_route'])){
  $o = $_POST['origin']; $d = $_POST['destination']; $desc = $_POST['description'] ?? '';
  $ins = $pdo->prepare("INSERT INTO routes (origin,destination,description) VALUES (?,?,?)");
  $ins->execute([$o,$d,$desc]);
  header('Location: routes.php'); exit;
}

$rows = $pdo->query("SELECT * FROM routes ORDER BY id DESC")->fetchAll();
?>

<style>
  .routes-header {
    background: linear-gradient(135deg, #2653ff, #1e3a8a);
    color: white;
    padding: 28px;
    border-radius: 14px;
    margin-bottom: 24px;
  }

  .routes-header h2 {
    margin: 0 0 8px;
    font-size: 26px;
  }

  .routes-header p {
    margin: 0;
    opacity: 0.9;
    font-size: 14px;
  }

  .add-route-card {
    background: white;
    border: 2px solid #e5e7eb;
    border-radius: 14px;
    padding: 28px;
    margin-bottom: 28px;
  }

  .add-route-card h3 {
    margin: 0 0 18px;
    font-size: 18px;
    color: #0f172a;
  }

  .form-group {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 14px;
    margin-bottom: 14px;
  }

  .form-group input {
    padding: 11px 13px !important;
    font-size: 14px !important;
  }

  .add-route-card .btn {
    padding: 11px 20px;
    font-size: 14px;
    font-weight: 600;
  }

  .routes-list {
    margin-top: 28px;
  }

  .routes-list h3 {
    margin: 0 0 18px;
    font-size: 18px;
    color: #0f172a;
  }

  .routes-table-wrapper {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    border: 2px solid #f3f4f6;
  }

  .routes-table {
    width: 100%;
    border-collapse: collapse;
  }

  .routes-table thead {
    background: linear-gradient(90deg, #f3f4f6, #f9fafb);
    border-bottom: 2px solid #e5e7eb;
  }

  .routes-table th {
    padding: 14px 16px;
    text-align: left;
    font-weight: 700;
    color: #374151;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .routes-table td {
    padding: 14px 16px;
    border-top: 1px solid #f3f4f6;
    font-size: 14px;
  }

  .routes-table tbody tr:hover {
    background: #f9fafb;
  }

  .route-number {
    font-weight: 700;
    color: #2653ff;
  }

  .route-path {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #0f172a;
    font-weight: 500;
  }

  .route-path i {
    color: #6b7280;
    font-size: 16px;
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

  @media (max-width: 600px) {
    .form-group {
      grid-template-columns: 1fr;
    }

    .routes-table {
      font-size: 13px;
    }

    .routes-table th,
    .routes-table td {
      padding: 10px 12px;
    }
  }
</style>

<div class="routes-header">
  <h2>Manage Routes</h2>
  <p>Add new routes to your bus booking system</p>
</div>

<div class="add-route-card">
  <h3>Add New Route</h3>
  <form method="post">
    <div class="form-group">
      <input class="input" name="origin" placeholder="Origin City" required>
      <input class="input" name="destination" placeholder="Destination City" required>
      <input class="input" name="description" placeholder="Description (optional)">
    </div>
    <button class="btn" name="add_route" type="submit">Add Route</button>
  </form>
</div>

<div class="routes-list">
  <h3>Existing Routes</h3>
  <?php if(empty($rows)): ?>
    <div class="empty-state">
      <i class="bx bx-inbox"></i>
      <p>No routes added yet. Create your first route above!</p>
    </div>
  <?php else: ?>
    <div class="routes-table-wrapper">
      <table class="routes-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Route</th>
            <th>Description</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($rows as $r): ?>
            <tr>
              <td><span class="route-number">#<?=$r['id']?></span></td>
              <td>
                <div class="route-path">
                  <i class="bx bx-map-pin"></i>
                  <strong><?=$r['origin']?></strong>
                  <i class="bx bx-right-arrow-alt"></i>
                  <strong><?=$r['destination']?></strong>
                </div>
              </td>
              <td><?=$r['description'] ?? '-'?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php require '../includes/footer.php'; ?>
