<?php
require '../db.php';
session_start();
if (!isset($_SESSION['user_id'])) { echo json_encode(['error'=>'Not logged']); exit; }

$user_id = $_SESSION['user_id'];
$schedule_id = intval($_POST['schedule_id'] ?? 0);
$seat = trim($_POST['seat'] ?? '');

if(!$schedule_id || !$seat) { echo json_encode(['error'=>'Missing data']); exit; }

// get price
$stmt = $pdo->prepare("SELECT price FROM schedules WHERE id = ?");
$stmt->execute([$schedule_id]);
$sch = $stmt->fetch();
if(!$sch){ echo json_encode(['error'=>'Schedule not found']); exit; }

$price = $sch['price'];

// attempt insert with transaction to avoid race
try {
  $pdo->beginTransaction();
  $check = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE schedule_id = ? AND seat_number = ?");
  $check->execute([$schedule_id,$seat]);
  if($check->fetchColumn()>0){
    $pdo->rollBack();
    echo json_encode(['error'=>'Seat already taken']);
    exit;
  }
  $ins = $pdo->prepare("INSERT INTO bookings (user_id,schedule_id,seat_number,price) VALUES (?,?,?,?)");
  $ins->execute([$user_id,$schedule_id,$seat,$price]);
  $pdo->commit();
  header('Location: /bus_booking/profile.php');
  exit;
} catch (Exception $e) {
  $pdo->rollBack();
  echo json_encode(['error'=>$e->getMessage()]);
  exit;
}
