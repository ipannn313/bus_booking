<?php
require '../db.php';
session_start();
if(!isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
require '../includes/header.php';

// Get stats
$routes_count = $pdo->query("SELECT COUNT(*) FROM routes")->fetchColumn();
$schedules_count = $pdo->query("SELECT COUNT(*) FROM schedules")->fetchColumn();
$bookings_count = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$revenue = $pdo->query("SELECT SUM(price) FROM bookings WHERE status='confirmed'")->fetchColumn();
?>

<style>
  .dashboard-header {
    background: linear-gradient(135deg, #2653ff, #1e3a8a);
    color: white;
    padding: 32px 28px;
    border-radius: 16px;
    margin-bottom: 28px;
    box-shadow: 0 8px 24px rgba(38, 83, 255, 0.15);
  }

  .dashboard-header h2 {
    margin: 0 0 8px;
    font-size: 28px;
  }

  .dashboard-header p {
    margin: 0;
    opacity: 0.9;
    font-size: 14px;
  }

  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 18px;
    margin-bottom: 32px;
  }

  .stat-card {
    background: linear-gradient(135deg, #f0f4ff, #f8fafc);
    border: 2px solid #e0e7ff;
    border-radius: 14px;
    padding: 24px;
    text-align: center;
    transition: all 0.2s ease;
  }

  .stat-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 28px rgba(38, 83, 255, 0.12);
    border-color: #2653ff;
  }

  .stat-icon {
    font-size: 32px;
    color: #2653ff;
    margin-bottom: 12px;
  }

  .stat-label {
    font-size: 13px;
    color: #6b7280;
    font-weight: 600;
    text-transform: uppercase;
    margin-bottom: 8px;
    letter-spacing: 0.5px;
  }

  .stat-value {
    font-size: 28px;
    font-weight: 700;
    color: #0f172a;
  }

  .management-section h3 {
    margin: 28px 0 18px;
    font-size: 18px;
    color: #0f172a;
  }

  .management-cards {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 16px;
  }

  .management-card {
    background: white;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    transition: all 0.2s ease;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .management-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    border-color: #2653ff;
  }

  .management-card i {
    font-size: 28px;
    color: #2653ff;
  }

  .management-card h4 {
    margin: 0;
    font-size: 16px;
    color: #0f172a;
  }

  .management-card p {
    margin: 0;
    font-size: 13px;
    color: #6b7280;
  }

  .management-card .btn {
    padding: 8px 12px;
    font-size: 14px;
    margin-top: 8px;
  }

  @media (max-width: 900px) {
    .stats-grid {
      grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    }

    .management-cards {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 600px) {
    .stats-grid {
      grid-template-columns: repeat(2, 1fr);
    }

    .management-cards {
      grid-template-columns: 1fr;
    }

    .dashboard-header {
      padding: 24px 20px;
    }
  }
</style>

<div class="dashboard-header">
  <h2>Admin Dashboard</h2>
  <p>Manage your bus booking system</p>
</div>

<div class="management-section">
  <h3>Management</h3>
  <div class="management-cards">
    <div class="management-card">
      <i class="bx bx-map"></i>
      <h4>Routes</h4>
      <p>Add or manage bus routes</p>
      <a class="btn" href="routes.php">Manage</a>
    </div>

    <div class="management-card">
      <i class="bx bx-calendar-check"></i>
      <h4>Schedules</h4>
      <p>Create and edit schedules</p>
      <a class="btn" href="schedules.php">Manage</a>
    </div>

    <div class="management-card">
      <i class="bx bx-list-check"></i>
      <h4>Bookings</h4>
      <p>View all user bookings</p>
      <a class="btn" href="bookings.php">View</a>
    </div>

    <div class="management-card">
      <i class="bx bx-bar-chart"></i>
      <h4>Reports</h4>
      <p>Analytics and insights</p>
      <a class="btn" href="reports.php">Open</a>
    </div>
  </div>
</div>

<?php require '../includes/footer.php'; ?>
