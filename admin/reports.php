<?php
require '../db.php';
session_start();
if(!isset($_SESSION['admin_id'])) header('Location: index.php');
require '../includes/header.php';
?>

<style>
  .reports-header {
    background: linear-gradient(135deg, #2653ff, #1e3a8a);
    color: white;
    padding: 28px;
    border-radius: 14px;
    margin-bottom: 28px;
  }

  .reports-header h2 {
    margin: 0 0 8px;
    font-size: 26px;
  }

  .reports-header p {
    margin: 0;
    opacity: 0.9;
    font-size: 14px;
  }

  .charts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
    gap: 20px;
    margin-bottom: 28px;
  }

  .chart-card {
    background: white;
    border: 2px solid #e5e7eb;
    border-radius: 14px;
    padding: 24px;
    transition: all 0.2s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
  }

  .chart-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    border-color: #2653ff;
  }

  .chart-card h3 {
    margin: 0 0 18px;
    font-size: 16px;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .chart-card h3 i {
    font-size: 20px;
    color: #2653ff;
  }

  .chart-container {
    position: relative;
    height: 250px;
  }

  @media (max-width: 900px) {
    .charts-grid {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 600px) {
    .reports-header {
      padding: 20px;
    }

    .chart-card {
      padding: 16px;
    }

    .chart-card h3 {
      font-size: 14px;
    }

    .chart-container {
      height: 200px;
    }
  }
</style>

<div class="reports-header">
  <h2>Analytics & Reports</h2>
  <p>View detailed insights about bookings, revenue, and performance</p>
</div>

<div class="charts-grid">
  
  <!-- Tickets by Route -->
  <div class="chart-card">
    <h3><i class="bx bx-bar-chart"></i>Tickets Booked by Route</h3>
    <div class="chart-container">
      <canvas id="chartByRoute"></canvas>
    </div>
  </div>

  <!-- Tickets by Day -->
  <div class="chart-card">
    <h3><i class="bx bx-line-chart"></i>Tickets Booked Per Day</h3>
    <div class="chart-container">
      <canvas id="chartByDay"></canvas>
    </div>
  </div>

  <!-- Revenue by Provider -->
  <div class="chart-card">
    <h3><i class="bx bx-pie-chart-alt"></i>Revenue by Provider</h3>
    <div class="chart-container">
      <canvas id="chartByProvider"></canvas>
    </div>
  </div>

  <!-- Most Popular Schedule -->
  <div class="chart-card">
    <h3><i class="bx bx-trending-up"></i>Most Popular Schedule</h3>
    <div class="chart-container">
      <canvas id="chartPopularSchedule"></canvas>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
async function fetchData(url){
  const res = await fetch(url);
  return await res.json();
}

// Tickets by Route
fetchData('/bus_booking/api/reports_bookings_by_route.php').then(j=>{
  new Chart(document.getElementById('chartByRoute'), {
    type: 'bar',
    data: { 
      labels: j.labels, 
      datasets: [{ 
        label:'Tickets Booked', 
        data:j.data, 
        backgroundColor:'rgba(38, 83, 255, 0.7)',
        borderColor:'rgba(38, 83, 255, 1)',
        borderWidth: 1,
        borderRadius: 6
      }]
    },
    options: { 
      responsive:true, 
      maintainAspectRatio:false, 
      plugins:{legend:{display:false}},
      scales: { y: { beginAtZero: true } }
    }
  });
});

// Tickets by Day
fetchData('/bus_booking/api/reports_bookings_by_day.php').then(j=>{
  new Chart(document.getElementById('chartByDay'), {
    type: 'line',
    data: { 
      labels:j.labels, 
      datasets:[{
        label:'Tickets', 
        data:j.data, 
        borderColor:'rgba(30, 58, 138, 1)', 
        backgroundColor:'rgba(38, 83, 255, 0.1)', 
        fill:true, 
        tension:0.4,
        borderWidth: 2,
        pointRadius: 4,
        pointBackgroundColor: 'rgba(38, 83, 255, 1)',
        pointBorderColor: '#fff',
        pointBorderWidth: 2
      }]
    },
    options:{ 
      responsive:true, 
      maintainAspectRatio:false,
      plugins:{legend:{display:false}},
      scales: { y: { beginAtZero: true } }
    }
  });
});

// Revenue by Provider
fetchData('/bus_booking/api/reports_revenue_by_provider.php').then(j=>{
  new Chart(document.getElementById('chartByProvider'), {
    type:'doughnut',
    data:{ 
      labels:j.labels, 
      datasets:[{
        data:j.data, 
        backgroundColor:[
          'rgba(38, 83, 255, 0.8)',
          'rgba(220, 38, 38, 0.8)',
          'rgba(22, 163, 74, 0.8)',
          'rgba(59, 130, 246, 0.8)',
          'rgba(168, 85, 247, 0.8)'
        ],
        borderColor: '#fff',
        borderWidth: 2
      }] 
    },
    options:{ 
      responsive:true, 
      maintainAspectRatio:false,
      plugins:{
        legend: {
          position: 'bottom',
          labels: { padding: 12 }
        }
      }
    }
  });
});

// Most Popular Schedule
fetchData('/bus_booking/api/reports_popular_schedule.php').then(j=>{
  new Chart(document.getElementById('chartPopularSchedule'), {
    type:'bar',
    data:{ 
      labels:j.labels, 
      datasets:[{
        label:'Tickets', 
        data:j.data, 
        backgroundColor:'rgba(22, 163, 74, 0.7)',
        borderColor:'rgba(22, 163, 74, 1)',
        borderWidth: 1,
        borderRadius: 6
      }]
    },
    options:{ 
      indexAxis:'y', 
      responsive:true, 
      maintainAspectRatio:false,
      plugins:{legend:{display:false}},
      scales: { x: { beginAtZero: true } }
    }
  });
});
</script>

<?php require '../includes/footer.php'; ?>
