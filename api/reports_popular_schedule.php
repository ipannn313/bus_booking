<?php
require '../db.php';
header('Content-Type: application/json');
session_start();
if(!isset($_SESSION['admin_id'])) { echo json_encode([]); exit; }

$stmt = $pdo->query("
    SELECT CONCAT(r.origin, ' → ', r.destination, ' (', s.departure, ')') as schedule_label, COUNT(b.id) as tickets
    FROM bookings b
    JOIN schedules s ON b.schedule_id = s.id
    JOIN routes r ON s.route_id = r.id
    GROUP BY b.schedule_id
    ORDER BY tickets DESC
    LIMIT 10
");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$labels = array_column($data, 'schedule_label');
$values = array_column($data, 'tickets');

echo json_encode(['labels'=>$labels, 'data'=>$values]);
