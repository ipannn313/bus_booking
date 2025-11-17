<?php
require '../db.php';
$sid = intval($_GET['schedule_id'] ?? 0);
$stmt = $pdo->prepare("SELECT seat_number FROM bookings WHERE schedule_id = ?");
$stmt->execute([$sid]);
echo json_encode($stmt->fetchAll(PDO::FETCH_COLUMN));
