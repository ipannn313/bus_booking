<?php
require '../db.php';
header('Content-Type: application/json');
session_start();
if(!isset($_SESSION['admin_id'])) { echo json_encode([]); exit; }

// Get number of tickets booked per day
$stmt = $pdo->query("
    SELECT DATE(created_at) as day, COUNT(*) as tickets 
    FROM bookings 
    GROUP BY DATE(created_at)
    ORDER BY DATE(created_at) ASC
");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$labels = array_column($data, 'day');
$values = array_column($data, 'tickets');

echo json_encode(['labels'=>$labels, 'data'=>$values]);
