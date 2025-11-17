<?php
require '../db.php';
$sql = "SELECT r.id, CONCAT(r.origin,' - ', r.destination) AS route_name, COUNT(b.id) AS total_booked
FROM routes r
LEFT JOIN schedules s ON s.route_id = r.id
LEFT JOIN bookings b ON b.schedule_id = s.id
GROUP BY r.id";
$stmt = $pdo->query($sql);
$res = $stmt->fetchAll();

$labels = []; $data = [];
foreach($res as $row){ $labels[] = $row['route_name']; $data[] = (int)$row['total_booked']; }
echo json_encode(['labels'=>$labels,'data'=>$data]);
