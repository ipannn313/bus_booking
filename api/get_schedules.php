<?php
require '../db.php';
$route_id = intval($_GET['route_id'] ?? 0);
$stmt = $pdo->prepare("SELECT id, departure, provider, price FROM schedules WHERE route_id = ? AND departure > NOW() ORDER BY departure ASC");
$stmt->execute([$route_id]);
echo json_encode($stmt->fetchAll());
