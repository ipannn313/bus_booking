<?php
require '../db.php';
header('Content-Type: application/json');
session_start();
if(!isset($_SESSION['admin_id'])) { echo json_encode([]); exit; }

$stmt = $pdo->query("
    SELECT s.provider, SUM(b.price) as revenue
    FROM bookings b
    JOIN schedules s ON b.schedule_id = s.id
    GROUP BY s.provider
    ORDER BY revenue DESC
");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$labels = array_column($data, 'provider');
$values = array_column($data, 'revenue');

echo json_encode(['labels'=>$labels, 'data'=>$values]);
