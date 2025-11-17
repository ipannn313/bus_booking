<?php
require 'db.php';
require 'includes/header.php';
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $email = $_POST['email']; $pass = $_POST['password'];
  $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->execute([$email]); $user=$stmt->fetch();
  if ($user && password_verify($pass, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    header('Location: index.php'); exit;
  } else $err = "Wrong credentials.";
}
?>
<style>
  .login-container {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 60vh;
    padding: 40px 20px;
  }

  .login-card {
    max-width: 420px;
    width: 100%;
    padding: 64px 40px;
  }

  .login-card h2 {
    text-align: center;
    margin-top: 0;
    margin-bottom: 36px;
    font-size: 32px;
  }

  .login-card .error {
    color: #dc2626;
    text-align: center;
    margin-bottom: 24px;
  }

  .form-field {
    margin-bottom: 28px;
  }

  .form-field:last-of-type {
    margin-bottom: 40px;
  }

  .form-field input {
    padding: 14px 16px !important;
    font-size: 15px !important;
  }

  .login-card .btn {
    width: 100%;
    text-align: center;
    padding: 14px 16px;
    font-size: 16px;
    margin-bottom: 20px;
  }

  .login-link {
    text-align: center;
    margin-top: 20px;
  }

  .login-link a {
    color: #2653ff;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
  }

  .login-link a:hover {
    text-decoration: underline;
  }
</style>

<div class="login-container">
  <div class="card login-card">
    <h2>Login</h2>
    <?php if(!empty($err)) echo "<p class='small error'>$err</p>"; ?>
    <form method="post">
      <div class="form-field">
        <input class="input" name="email" placeholder="Email" required>
      </div>
      <div class="form-field">
        <input class="input" name="password" type="password" placeholder="Password" required>
      </div>
      <button class="btn" type="submit">Login</button>
    </form>
    <div class="login-link">
      Don't have an account? <a href="/bus_booking/register.php">Register here</a>
    </div>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
