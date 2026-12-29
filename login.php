<?php 
// Ensure consistent session configuration
$sessionPath = __DIR__ . '/sessions';
if (is_dir($sessionPath) && is_writable($sessionPath)) {
    session_save_path($sessionPath);
}
session_start(); 
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Digibuild — User Login</title>
  <link rel="icon" type="image/png" href="logo1.png">
  <link rel="stylesheet" href="style.css">
</head>
<body class="page-login">
  <div class="wrap">
  <main class="card">
  <h2>User Login</h2>
  <?php if(!empty($_SESSION['error'])): ?>
    <div class="error"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
  <?php endif; ?>
  <?php if(!empty($_SESSION['message'])): ?>
    <div class="success"><?php echo htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?></div>
  <?php endif; ?>
  <form action="authenticate.php" method="post">
    <input type="hidden" name="role" value="user">
    <label>Email: <input type="email" name="email" required></label>
    <label>Password: <input type="password" name="password" required></label>
    <button type="submit">Log in</button>
  </form>
  <footer class="hint"><a href="admin_login.php">Admin login</a> · <a href="register.php">Register</a></footer>
  </main>
  </div>
</body>
</html>
