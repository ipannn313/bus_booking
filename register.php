<?php
require 'db.php';
require 'includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $pass = $_POST['password'];
  if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
    $err = "Invalid input.";
  } else {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
    try {
      $stmt->execute([$name,$email,$hash]);
      header('Location: login.php?registered=1'); exit;
    } catch (PDOException $e) {
      $err = (strpos($e->getMessage(),'1062')!==false) ? 'Email already used' : $e->getMessage();
    }
  }
}
?>
<style>
  .register-container {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 60vh;
    padding: 40px 20px;
  }

  .register-card {
    max-width: 420px;
    width: 100%;
    padding: 64px 40px;
  }

  .register-card h2 {
    text-align: center;
    margin-top: 0;
    margin-bottom: 36px;
    font-size: 32px;
  }

  .register-card .error {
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

  .register-card .btn {
    width: 100%;
    text-align: center;
    padding: 14px 16px;
    font-size: 16px;
    margin-bottom: 20px;
  }

  .register-link {
    text-align: center;
    margin-top: 20px;
  }

  .register-link a {
    color: #2653ff;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
  }

  .register-link a:hover {
    text-decoration: underline;
  }
</style>

<div class="register-container">
  <div class="card register-card">
    <h2>Register</h2>
    <?php if(!empty($err)) echo "<p class='small error'>$err</p>"; ?>
    <form method="post">
      <div class="form-field">
        <input class="input" name="name" placeholder="Full name" required>
      </div>
      <div class="form-field">
        <input class="input" name="email" placeholder="Email" required>
      </div>
      <div class="form-field">
        <input class="input" name="password" type="password" placeholder="Password (min 6)" required>
      </div>
      <button class="btn" type="submit">Register</button>
    </form>
    <div class="register-link">
      Already have an account? <a href="/bus_booking/login.php">Login here</a>
    </div>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
