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
  <title>Digibuild — Admin Login</title>
  <link rel="icon" type="image/png" href="logo1.png">
  <link rel="stylesheet" href="style.css">
</head>
<body class="page-login">
  <div class="wrap">
  <main class="card">
  <h2>Admin Login</h2>
  <?php if(!empty($_SESSION['error'])): ?>
    <div class="error"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
  <?php endif; ?>
  <form action="authenticate.php" method="post">
    <input type="hidden" name="role" value="admin">
    <label>Email: <input type="email" name="email" required></label>
    <label>Password: <input type="password" name="password" required></label>
    <button type="submit">Log in as admin</button>
  </form>
  <footer class="hint"><a href="login.php">User login</a></footer>
  </main>
  </div>
</body>
</html>
