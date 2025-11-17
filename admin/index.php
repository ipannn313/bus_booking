<?php
require '../db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = $_POST['username']; $pass = $_POST['password'];
  $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
  $stmt->execute([$user]); $a = $stmt->fetch();
  if ($a && password_verify($pass, $a['password'])) {
    $_SESSION['admin_id'] = $a['id']; header('Location: dashboard.php'); exit;
  } else $err='Wrong credentials';
}
?>
<!doctype html><html><head><link rel="stylesheet" href="/bus_booking/assets/css/style.css"></head><body>
<div class="container" style="display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px;">
  <div class="card" style="max-width: 420px; width: 100%; padding: 64px 40px;">
    <h2 style="text-align: center; margin-top: 0; margin-bottom: 36px; font-size: 32px;">Admin Login</h2>
    <?php if(!empty($err)) echo "<p class='small' style='color:red; text-align: center; margin-bottom: 24px;'>$err</p>"; ?>
    <form method="post">
      <div style="margin-bottom: 28px;">
        <input class="input" name="username" placeholder="Username" required style="padding: 14px 16px; font-size: 15px;">
      </div>
      <div style="margin-bottom: 40px;">
        <input class="input" name="password" type="password" placeholder="Password" required style="padding: 14px 16px; font-size: 15px;">
      </div>
      <button class="btn" type="submit" style="width: 100%; text-align: center; padding: 14px 16px; font-size: 16px; margin-bottom: 20px;">Login</button>
    </form>
  </div>
</div>
</body></html>
