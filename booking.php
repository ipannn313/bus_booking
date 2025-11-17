<?php
require 'db.php';
require 'includes/header.php';
$stmt = $pdo->query("SELECT * FROM routes ORDER BY origin, destination");
$routes = $stmt->fetchAll();
?>
<div class="card">
  <h2>Choose Your Route</h2>
  <p class="small" style="margin: 12px 0 24px;">Select a route to view available schedules</p>
  
  <div class="route-cards-grid">
    <?php foreach($routes as $r): ?>
      <div class="route-card" data-route-id="<?=$r['id']?>">
        <div class="route-content">
          <div class="route-locations">
            <div class="location origin">
              <i class="bx bxs-map"></i>
              <span><?=$r['origin']?></span>
            </div>
            <div class="route-arrow">
              <i class="bx bx-right-arrow-alt"></i>
            </div>
            <div class="location destination">
              <i class="bx bxs-map"></i>
              <span><?=$r['destination']?></span>
            </div>
          </div>
          <button class="btn-select-route" type="button">View Schedules</button>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div id="schedulesArea" style="margin-top: 28px; display: none;">
    <h3>Available Schedules</h3>
    <div id="schedulesContent"></div>
  </div>
</div>

<style>
  .route-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 16px;
    margin: 18px 0;
  }

  .route-card {
    background: linear-gradient(135deg, #e3f2fd, #f3e5f5);
    border: 2px solid #e0e0e0;
    border-radius: 14px;
    padding: 20px;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    flex-direction: column;
  }

  .route-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 28px rgba(38, 83, 255, 0.15);
    border-color: #2653ff;
    background: linear-gradient(135deg, #bbdefb, #e1bee7);
  }

  .route-content {
    display: flex;
    flex-direction: column;
    gap: 16px;
  }

  .route-locations {
    display: flex;
    align-items: center;
    gap: 12px;
    justify-content: center;
  }

  .location {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: #0f172a;
    flex: 1;
    text-align: center;
  }

  .location i {
    font-size: 20px;
    color: #2653ff;
  }

  .route-arrow {
    color: #6b7280;
    font-size: 18px;
  }

  .btn-select-route {
    background: #2653ff;
    color: white;
    border: none;
    padding: 10px 16px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    font-size: 14px;
  }

  .btn-select-route:hover {
    background: #1e3a8a;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(38, 83, 255, 0.3);
  }

  .schedules-table-wrapper {
    overflow-x: auto;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  }

  .schedules-table {
    width: 100%;
    border-collapse: collapse;
  }

  .schedules-table thead {
    background: linear-gradient(90deg, #2653ff, #1e3a8a);
    color: white;
  }

  .schedules-table th {
    padding: 14px;
    text-align: left;
    font-weight: 600;
  }

  .schedules-table td {
    padding: 12px 14px;
    border-top: 1px solid #e6eef8;
  }

  .schedules-table tbody tr:hover {
    background: #f0f4ff;
  }

  .schedule-price {
    font-weight: 700;
    color: #2653ff;
    font-size: 16px;
  }

  @media (max-width: 900px) {
    .route-cards-grid {
      grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    }
  }

  @media (max-width: 600px) {
    .route-cards-grid {
      grid-template-columns: 1fr;
    }

    .route-locations {
      flex-wrap: wrap;
    }
  }
</style>

<script>
document.querySelectorAll('.btn-select-route').forEach(btn => {
  btn.addEventListener('click', async (e) => {
    e.preventDefault();
    const routeId = btn.closest('.route-card').dataset.routeId;
    await loadSchedules(routeId);
  });
});

async function loadSchedules(routeId) {
  try {
    const res = await fetch('/bus_booking/api/get_schedules.php?route_id=' + routeId);
    const schedules = await res.json();
    
    const schedulesArea = document.getElementById('schedulesArea');
    const schedulesContent = document.getElementById('schedulesContent');
    
    if (schedules.length === 0) {
      schedulesContent.innerHTML = '<p class="small">No upcoming schedules available for this route.</p>';
    } else {
      let html = '<div class="schedules-table-wrapper"><table class="schedules-table"><thead><tr><th>Departure</th><th>Provider</th><th>Price</th><th></th></tr></thead><tbody>';
      schedules.forEach(s => {
        html += `<tr>
          <td>${s.departure}</td>
          <td>${s.provider}</td>
          <td class="schedule-price">RM ${s.price}</td>
          <td><a class="btn" href="seat_select.php?schedule_id=${s.id}" style="display: inline-block; padding: 8px 12px; font-size: 14px;">Book Now</a></td>
        </tr>`;
      });
      html += '</tbody></table></div>';
      schedulesContent.innerHTML = html;
    }
    
    schedulesArea.style.display = 'block';
    schedulesArea.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  } catch (error) {
    console.error('Error loading schedules:', error);
    alert('Error loading schedules. Please try again.');
  }
}
</script>

<?php require 'includes/footer.php'; ?>
